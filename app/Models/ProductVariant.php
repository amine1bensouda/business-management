<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'name', 'attribute', 'value', 'price_modifier', 
        'stock_modifier', 'sku_suffix', 'is_active'
    ];

    protected $casts = [
        'price_modifier' => 'decimal:2',
        'stock_modifier' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByAttribute($query, $attribute)
    {
        return $query->where('attribute', $attribute);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return "{$this->attribute}: {$this->value}";
    }

    public function getEffectivePriceAttribute()
    {
        return $this->product->price + $this->price_modifier;
    }

    public function getEffectiveStockAttribute()
    {
        return max(0, $this->product->stock_quantity + $this->stock_modifier);
    }

    public function getFullSkuAttribute()
    {
        $baseSku = $this->product->sku;
        return $this->sku_suffix ? "{$baseSku}-{$this->sku_suffix}" : $baseSku;
    }
}






