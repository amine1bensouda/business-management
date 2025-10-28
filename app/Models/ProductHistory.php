<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'user_id', 'action', 'field', 'old_value', 
        'new_value', 'description', 'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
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
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByField($query, $field)
    {
        return $query->where('field', $field);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getFormattedOldValueAttribute()
    {
        return $this->formatValue($this->old_value);
    }

    public function getFormattedNewValueAttribute()
    {
        return $this->formatValue($this->new_value);
    }

    private function formatValue($value)
    {
        if (is_null($value)) {
            return 'N/A';
        }

        // Formatage selon le type de champ
        switch ($this->field) {
            case 'price':
            case 'cost_price':
                return number_format($value, 2) . ' €';
            case 'stock_quantity':
            case 'min_stock_level':
                return number_format($value);
            case 'is_active':
                return $value ? 'Oui' : 'Non';
            default:
                return $value;
        }
    }

    public function getActionBadgeAttribute()
    {
        $badges = [
            'created' => 'success',
            'updated' => 'primary',
            'stock_changed' => 'warning',
            'price_changed' => 'info',
            'deleted' => 'danger',
            'restored' => 'secondary'
        ];

        return $badges[$this->action] ?? 'secondary';
    }
}






