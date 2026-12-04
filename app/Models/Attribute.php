<?php

namespace App\Models;

use App\Models\AttributeValue;
use Eloquent;

class Attribute extends Eloquent
{
    protected $table = 'attributes';

    public function attribute_values()
    {
        return $this->hasMany(AttributeValue::class, 'attribute_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->where('is_deleted', 0);
    }
}
