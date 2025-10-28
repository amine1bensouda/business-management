<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'contact_person', 'email', 'phone', 'address', 'city', 
        'postal_code', 'country', 'website', 'tax_number', 'payment_terms', 
        'notes', 'is_active', 'logo'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relations
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeWithProducts($query)
    {
        return $query->whereHas('products');
    }

    // Accessors
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->postal_code,
            $this->country
        ]);
        
        return implode(', ', $parts);
    }

    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    public function getActiveProductsCountAttribute()
    {
        return $this->products()->where('is_active', true)->count();
    }

    public function getTotalValueAttribute()
    {
        return $this->products()->sum(\DB::raw('price * stock_quantity'));
    }

    public function getLowStockProductsCountAttribute()
    {
        return $this->products()->whereRaw('stock_quantity <= min_stock_level')->count();
    }

    // Methods
    public function hasProducts()
    {
        return $this->products()->count() > 0;
    }

    public function canBeDeleted()
    {
        return !$this->hasProducts();
    }

    public function getLogoUrl()
    {
        if ($this->logo) {
            return Storage::disk('public')->url($this->logo);
        }
        return null;
    }
}

