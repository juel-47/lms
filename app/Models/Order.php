<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'subtotal',
        'discount_amount',
        'total_amount',
        'coupon_id',
        'payment_method',
        'payment_status',
        'transaction_id',
        'gateway_response',
        'paid_at',
    ];

    protected $casts = [
        'gateway_response' => 'json',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
