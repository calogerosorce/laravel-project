<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function languages()
    {
        return $this->belongsToMany(Language::class);
    }
}
