<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'merchant_id',
        'status',
        'total_price',
        'address',
        'order_note'
    ];

    // Relasi ke User (customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke User (merchant)
    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    // Relasi dengan OrderItems
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi dengan Invoice
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
