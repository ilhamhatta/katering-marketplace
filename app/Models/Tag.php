<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'slug']; // Kolom yang dapat diisi

    // Relasi Many-to-Many ke Model Menu
    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_tag', 'tag_id', 'menu_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
