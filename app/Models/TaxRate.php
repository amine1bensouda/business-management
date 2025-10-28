<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'rate', 'is_active', 'is_default'
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('rate');
    }

    // Accessors
    public function getFormattedRateAttribute()
    {
        return number_format($this->rate, 2) . '%';
    }

    public function getUsedInProductsCountAttribute()
    {
        return Product::where('vat_rate', $this->rate)->count();
    }

    public function getUsedInQuotesCountAttribute()
    {
        return QuoteItem::whereHas('quote', function($q) {
            $q->where('vat_rate', $this->rate);
        })->count();
    }

    public function getUsedInInvoicesCountAttribute()
    {
        return InvoiceItem::whereHas('invoice', function($q) {
            $q->where('vat_rate', $this->rate);
        })->count();
    }

    // Methods
    public function isUsed()
    {
        return $this->used_in_products_count > 0 || 
               $this->used_in_quotes_count > 0 || 
               $this->used_in_invoices_count > 0;
    }

    public function canBeDeleted()
    {
        return !$this->isUsed();
    }

    public function calculateTax($amount)
    {
        return ($amount * $this->rate) / 100;
    }

    public function calculateAmountWithTax($amount)
    {
        return $amount + $this->calculateTax($amount);
    }

    public function calculateAmountWithoutTax($amountWithTax)
    {
        return $amountWithTax / (1 + ($this->rate / 100));
    }

    public static function getDefault()
    {
        return static::where('is_default', true)->where('is_active', true)->first();
    }

    public static function getDefaultRate()
    {
        $default = static::getDefault();
        return $default ? $default->rate : 20; // 20% par défaut
    }
}

