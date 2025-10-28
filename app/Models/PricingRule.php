<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PricingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'type', 'value', 'minimum_amount', 
        'minimum_quantity', 'start_date', 'end_date', 'is_active', 'conditions'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'conditions' => 'array',
    ];

    // Relations
    public function products()
    {
        return $this->belongsToMany(Product::class, 'pricing_rule_products');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        $now = now()->toDateString();
        return $query->where(function($q) use ($now) {
            $q->whereNull('start_date')
              ->orWhere('start_date', '<=', $now);
        })->where(function($q) use ($now) {
            $q->whereNull('end_date')
              ->orWhere('end_date', '>=', $now);
        });
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Accessors
    public function getIsValidAttribute()
    {
        $now = now()->toDateString();
        
        if (!$this->is_active) {
            return false;
        }

        if ($this->start_date && $this->start_date > $now) {
            return false;
        }

        if ($this->end_date && $this->end_date < $now) {
            return false;
        }

        return true;
    }

    public function getFormattedValueAttribute()
    {
        if ($this->type === 'percentage') {
            return $this->value . '%';
        }
        
        return number_format($this->value, 2) . ' €';
    }

    // Methods
    public function calculateDiscount($product, $quantity = 1, $client = null)
    {
        if (!$this->is_valid) {
            return 0;
        }

        // Vérifier les conditions
        if (!$this->meetsConditions($product, $quantity, $client)) {
            return 0;
        }

        $originalPrice = $product->price * $quantity;

        switch ($this->type) {
            case 'percentage':
                return $originalPrice * ($this->value / 100);
            case 'fixed_amount':
                return min($this->value, $originalPrice);
            case 'bulk_discount':
                if ($quantity >= $this->minimum_quantity) {
                    return $originalPrice * ($this->value / 100);
                }
                break;
            case 'category_discount':
                if ($product->category && isset($this->conditions['category']) && 
                    $product->category === $this->conditions['category']) {
                    return $originalPrice * ($this->value / 100);
                }
                break;
            case 'client_discount':
                if ($client && isset($this->conditions['client_id']) && 
                    $client->id == $this->conditions['client_id']) {
                    return $originalPrice * ($this->value / 100);
                }
                break;
        }

        return 0;
    }

    private function meetsConditions($product, $quantity, $client)
    {
        // Vérifier le montant minimum
        if ($this->minimum_amount && ($product->price * $quantity) < $this->minimum_amount) {
            return false;
        }

        // Vérifier la quantité minimum
        if ($this->minimum_quantity && $quantity < $this->minimum_quantity) {
            return false;
        }

        // Vérifier les conditions spécifiques
        if ($this->conditions) {
            foreach ($this->conditions as $key => $value) {
                switch ($key) {
                    case 'category':
                        if ($product->category !== $value) {
                            return false;
                        }
                        break;
                    case 'client_id':
                        if (!$client || $client->id != $value) {
                            return false;
                        }
                        break;
                    case 'product_ids':
                        if (!in_array($product->id, $value)) {
                            return false;
                        }
                        break;
                }
            }
        }

        return true;
    }
}






