<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class recentlyViewed extends Model
{
    public $table = 'recently_viewed';

    public function getProduct()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
