<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute() {
        if(str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        if(str_starts_with($this->image, 'images/')) {
            return asset($this->images);
        }
        return asset('storage/' . $this->images);
    }
}
