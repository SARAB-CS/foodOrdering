<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'name_jp'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}