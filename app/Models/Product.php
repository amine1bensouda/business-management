<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TracksProductHistory;

class Product extends Model
{
    use HasFactory, TracksProductHistory;

    protected $fillable = [
        'name', 'description', 'sku', 'barcode', 'price', 'cost_price', 'stock_quantity',
        'min_stock_level', 'unit', 'vat_rate', 'category', 'is_active', 'image'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relations
    public function quoteItems()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryItems()
    {
        return $this->hasMany(DeliveryItem::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock_quantity <= min_stock_level');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', 0);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByPriceRange($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price', [$minPrice, $maxPrice]);
    }

    public function scopeWithBarcode($query)
    {
        return $query->whereNotNull('barcode');
    }

    public function scopeWithoutBarcode($query)
    {
        return $query->whereNull('barcode');
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return money($this->price);
    }

    public function getFormattedCostPriceAttribute()
    {
        return $this->cost_price ? money($this->cost_price) : 'N/A';
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock_quantity == 0) {
            return 'out_of_stock';
        } elseif ($this->stock_quantity <= $this->min_stock_level) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    public function getStockStatusBadgeAttribute()
    {
        $badges = [
            'out_of_stock' => 'danger',
            'low_stock' => 'warning',
            'in_stock' => 'success'
        ];

        return $badges[$this->stock_status] ?? 'secondary';
    }

    public function getProfitMarginAttribute()
    {
        if (!$this->cost_price || $this->cost_price == 0) {
            return null;
        }
        
        return round((($this->price - $this->cost_price) / $this->cost_price) * 100, 2);
    }
}
