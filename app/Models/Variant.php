<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VariantValue;

class Variant extends Model
{
    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function variant_values()
    {
        return $this->hasMany(VariantValue::class, 'variant_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->where('is_deleted', 0);
    }
}
