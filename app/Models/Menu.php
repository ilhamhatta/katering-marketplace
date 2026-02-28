<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'price',
        'category_id',
        'image_url',
        'slug',
        'is_available'
    ];

    protected $hidden = ['user_id', 'category_id'];

    // Relasi dengan User (Merchant)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi dengan Review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Relasi dengan OrderItem
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'menu_tag', 'menu_id', 'tag_id');
    }
}
