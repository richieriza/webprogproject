<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $image = $this->image;

                if (str_starts_with($image, 'http')) {
                    return $image;
                }

                if (str_starts_with($image, 'images/')) {
                    return asset($image);
                }

                return asset('storage/' . $image);
            }
        );
    }
}
