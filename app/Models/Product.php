<?php

namespace App\Models;
use App\Models\ProductGraphics;
use App\Models\UserReview;
use App\Models\Category;
use App\Models\ProductVariantValue;
use App\Models\ProductAttribute;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $appends = [
        'images',
        //'color_options',

    ];

    public function product_main_images()
    {
        return $this->hasMany(ProductGraphics::class, 'product_id', 'id');
    }

    public function getImagesAttribute()
    {
        $imgs = $this->product_main_images;

        $front = null;
        $back = null;

        foreach ($imgs as $img) {
            if ($img->is_front && ! $front) {
                $front = $img->graphic;
            }
            if ($img->is_back && ! $back) {
                $back = $img->graphic;
            }
            if ($front && $back) {
                break;
            }
        }

        $fallback = $imgs->pluck('graphic');
        $first = $front ?? $fallback->get(1);
        $second = $back ?? $fallback->get(1) ?? $first;

        return [
            'first' => Config('constant.PRODUCT_IMAGE_URL').$first,
            'second' => Config('constant.PRODUCT_IMAGE_URL').$second,
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id')->with('parentcategory');
    }

    public function mainCategory()
    {
        return $this->belongsTo(Category::class, 'main_category_id')->with('parentcategory');
    }

    public function mainSubCategory()
    {
        return $this->belongsTo(Category::class, 'main_sub_category_id');
    }

    public function mainChildCategory()
    {
        return $this->belongsTo(Category::class, 'main_child_category_id');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function ProductVariantCombination()
    {
        return $this->hasMany(ProductVariantCombination::class, 'product_id');
    }

    public function getProductAttributeValue()
    {
        return $this->hasMany(ProductAttribute::class, 'product_id');
    }


    public function ProductGraphics()
    {
        return $this->hasMany(ProductGraphics::class, 'product_id');
    }

    public function reviews()
    {
        return $this->hasMany(UserReview::class, 'product_id')
            ->where('is_active', 1);
    }

    public function frontProductImage()
    {
        return $this->hasMany(ProductGraphics::class, 'product_id')->where('is_front', 1);
    }
    public function backProductImage()
    {
        return $this->hasMany(ProductGraphics::class, 'product_id')->where('is_back', 1);
    }

    public function firstProductImage()
    {
        return $this->hasOne(ProductGraphics::class, 'product_id')->where('is_front', 1);
    }

    public function getProductVariantValue()
    {
        return $this->hasMany(ProductVariantValue::class, 'product_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->where('is_deleted', 0);
    }
}
