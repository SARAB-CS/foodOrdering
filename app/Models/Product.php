<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name_ar',
        'name_en',
        'name_jp',
        'description',
        'price',
        'ingredients_ar',
        'ingredients_en'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
