<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_number', 'client_id', 'quote_date', 'validity_date', 'status',
        'subtotal', 'vat_amount', 'total', 'notes', 'terms'
    ];

    protected $casts = [
        'quote_date' => 'date',
        'validity_date' => 'date',
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'rejected');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeExpired($query)
    {
        return $query->where('validity_date', '<', now());
    }

    public function scopeValid($query)
    {
        return $query->where('validity_date', '>=', now());
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'draft' => 'secondary',
            'sent' => 'warning',
            'accepted' => 'success',
            'rejected' => 'danger',
            'expired' => 'dark'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getIsExpiredAttribute()
    {
        return $this->validity_date < now();
    }
}
