<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VariantValue;

class ProductVariant extends Model
{
    public function variant()
    {
        return $this->belongsTo(Variant::class, 'variant_id', 'id');
    }

    public function variantValues()
    {
        return $this->hasMany(ProductVariantValue::class, 'product_variant_id');
    }
}
