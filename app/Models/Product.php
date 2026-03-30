<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'description', 'price', 'stock', 'image_url'];


    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }
}
