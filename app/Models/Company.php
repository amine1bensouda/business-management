<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'postal_code', 
        'country', 'siret', 'vat_number', 'logo', 'website', 'description'
    ];

    // Relations
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    // Accessors
    public function getFullAddressAttribute()
    {
        return $this->address . ', ' . $this->postal_code . ' ' . $this->city . ', ' . $this->country;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
