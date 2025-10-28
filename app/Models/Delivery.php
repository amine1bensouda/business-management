<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_number', 'order_id', 'client_id', 'employee_id', 'delivery_date',
        'status', 'tracking_number', 'carrier', 'shipping_address', 'notes'
    ];

    protected $casts = [
        'delivery_date' => 'date',
    ];

    // Relations
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function items()
    {
        return $this->hasMany(DeliveryItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'in_transit' => 'info',
            'delivered' => 'success',
            'failed' => 'danger',
            'returned' => 'dark'
        ];

        return $badges[$this->status] ?? 'secondary';
    }
}
