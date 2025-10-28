<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'description', 'type', 'value', 'min_amount', 
        'max_amount', 'usage_limit', 'used_count', 'starts_at', 
        'expires_at', 'is_active'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('starts_at')
                  ->orWhere('starts_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePercentage($query)
    {
        return $query->where('type', 'percentage');
    }

    public function scopeFixed($query)
    {
        return $query->where('type', 'fixed');
    }

    public function scopeAvailable($query)
    {
        return $query->where(function($q) {
            $q->whereNull('usage_limit')
              ->orWhereRaw('used_count < usage_limit');
        });
    }

    // Accessors
    public function getFormattedValueAttribute()
    {
        if ($this->type === 'percentage') {
            return number_format($this->value, 2) . '%';
        }
        return money($this->value);
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at && $this->expires_at < now();
    }

    public function getIsNotStartedAttribute()
    {
        return $this->starts_at && $this->starts_at > now();
    }

    public function getIsValidAttribute()
    {
        return $this->is_active && 
               !$this->is_expired && 
               !$this->is_not_started &&
               (!$this->usage_limit || $this->used_count < $this->usage_limit);
    }

    public function getRemainingUsesAttribute()
    {
        if (!$this->usage_limit) {
            return null;
        }
        return max(0, $this->usage_limit - $this->used_count);
    }

    public function getUsagePercentageAttribute()
    {
        if (!$this->usage_limit) {
            return null;
        }
        return round(($this->used_count / $this->usage_limit) * 100, 2);
    }

    // Methods
    public function calculateDiscount($amount)
    {
        if (!$this->is_valid) {
            return 0;
        }

        if ($this->type === 'percentage') {
            $discount = ($amount * $this->value) / 100;
        } else {
            $discount = $this->value;
        }

        // Appliquer le montant maximum de remise
        if ($this->max_amount && $discount > $this->max_amount) {
            $discount = $this->max_amount;
        }

        return min($discount, $amount); // Ne peut pas dépasser le montant total
    }

    public function calculateFinalAmount($amount)
    {
        $discount = $this->calculateDiscount($amount);
        return max(0, $amount - $discount);
    }

    public function canBeUsed()
    {
        return $this->is_valid;
    }

    public function isValidForAmount($amount)
    {
        if (!$this->canBeUsed()) {
            return false;
        }

        if ($this->min_amount && $amount < $this->min_amount) {
            return false;
        }

        return true;
    }

    public function incrementUsage()
    {
        $this->increment('used_count');
    }

    public function decrementUsage()
    {
        if ($this->used_count > 0) {
            $this->decrement('used_count');
        }
    }

    public function resetUsage()
    {
        $this->update(['used_count' => 0]);
    }

    public function getStatusBadgeAttribute()
    {
        if (!$this->is_active) {
            return 'secondary';
        }

        if ($this->is_expired) {
            return 'danger';
        }

        if ($this->is_not_started) {
            return 'warning';
        }

        if (!$this->usage_limit || $this->used_count < $this->usage_limit) {
            return 'success';
        }

        return 'info';
    }

    public function getStatusTextAttribute()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }

        if ($this->is_expired) {
            return 'Expirée';
        }

        if ($this->is_not_started) {
            return 'Pas encore active';
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return 'Limite atteinte';
        }

        return 'Active';
    }

    public static function findByCode($code)
    {
        return static::where('code', $code)->first();
    }

    public static function getValidDiscounts()
    {
        return static::valid()->available()->get();
    }
}

