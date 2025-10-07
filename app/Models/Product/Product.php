<?php

namespace App\Models\Product;

// use App\Models\Images\Images;
use Nette\Utils\Image;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
