<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity', 'old_stock', 'new_stock', 'reason'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getTypeLabelAttribute()
    {
        $labels = [
            'add' => 'Ajout',
            'remove' => 'Retrait',
            'set' => 'Définition',
            'inventory' => 'Inventaire',
            'sale' => 'Vente',
            'purchase' => 'Achat',
        ];

        return $labels[$this->type] ?? ucfirst($this->type);
    }

    public function getQuantityFormattedAttribute()
    {
        $sign = $this->quantity > 0 ? '+' : '';
        return $sign . $this->quantity;
    }
}
