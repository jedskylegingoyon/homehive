<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'total_amount', 'discount_amount', 
        'tax_amount', 'shipping_amount', 'status', 'payment_status', 
        'payment_method', 'shipping_address', 'shipping_city', 
        'shipping_postal_code', 'shipping_phone', 'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getGrandTotalAttribute()
    {
        return $this->total_amount + $this->tax_amount + $this->shipping_amount - $this->discount_amount;
    }
}