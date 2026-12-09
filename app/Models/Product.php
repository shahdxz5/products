<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable=[
        'category_id',
        'name',
        'description',
        'price',
        'stock_quantity',
        'image',
    ];

    protected $appends=['image_url'];

    protected function casts(): array
    {
        return [
            'price'=>'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/'.$this->image):null;
    }
}
