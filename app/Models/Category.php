<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'category_name'
    ];

    // Relasi: 1 kategori punya banyak produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

