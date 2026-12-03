<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use File;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id')
            ->where('is_active', 1)
            ->where('is_deleted', 0);
    }

    public function parentcategory()
    {
        return $this->hasOne(Category::class, 'id', 'parent_id');
    }
    public function superparentcategory()
    {
        return $this->hasOne(Category::class, 'id', 'parent_id');
    }
    // newly added

    public function ancestors()
    {
        $ancestors = collect([]);
        $parent = $this->parent;

        while ($parent) {
            $ancestors->prepend($parent); // prepend to maintain the order from root to child
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    // newly added


    function getImageAttribute($value = "")
    {
        if ($value != "" && File::exists(Config('constant.CATEGORY_IMAGE_ROOT_PATH') . $value)) {
            return  Config('constant.CATEGORY_IMAGE_URL') . $value;
        }
    }

    function getImage2Attribute($value = "")
    {
        if ($value != "" && File::exists(Config('constant.CATEGORY_IMAGE_ROOT_PATH') . $value)) {
            return  Config('constant.CATEGORY_IMAGE_URL') . $value;
        }
    }

    public function getActiveCategories()
    {
        return self::whereNull('parent_id')
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->select('id', 'parent_id', 'category_type_id', 'name', 'slug', 'description', 'image', 'image2', 'image3', 'style_type', 'show_on_menu', 'thumbnail_image', 'video', 'priority')
            ->orderBy('priority', 'ASC')
            ->with('subcategories') // Eager loading subcategories
            ->limit(4)
            ->get(); // Now returns a collection, not an array
    }


    public function getAllCategories()
    {
        return self::whereNull('parent_id')
            ->where('is_deleted', 0)
            ->where('is_active', 1)
            ->where('show_on_menu', 1)
            ->where('category_type_id', 2)
            ->select('id', 'parent_id', 'category_type_id', 'name', 'slug', 'description', 'image', 'image2', 'image3', 'style_type', 'show_on_menu', 'thumbnail_image', 'video', 'priority')
            ->orderBy('category_order', 'ASC')
            ->with(['subcategories' => function ($query) {
				$query->orderBy('category_order', 'ASC');
			}])   // Eager loading subcategories
            // ->limit(4)
            ->get(); // Now returns a collection, not an array
	}

    public function getAllCollections()
    {
        return self::whereNull('parent_id')
            ->where('is_deleted', 0)
            ->where('is_active', 1)
            ->where('show_on_menu', 1)
            ->where('category_type_id', 1)
            ->select('id', 'parent_id', 'category_type_id', 'name', 'slug', 'description', 'image', 'image2', 'image3', 'style_type', 'show_on_menu', 'thumbnail_image', 'video', 'priority')
            ->orderBy('category_order', 'ASC')
            ->with(['subcategories' => function ($query) {
				$query->orderBy('category_order', 'ASC');
			}])   // Eager loading subcategories
            // ->limit(4)
            ->get(); // Now returns a collection, not an array
	}

    // public function subcategories()
    // {
    //     return $this->hasMany(Category::class, 'parent_id');
    // }

    // App\Models\Category.php

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->orderBy('priority', 'ASC')
            ->with('subcategories'); // 👈 recursive relation
    }



    function getThumbnailImageAttribute($value = "")
    {
        if ($value != "" && File::exists(Config('constant.CATEGORY_IMAGE_ROOT_PATH') . $value)) {
            return  Config('constant.CATEGORY_IMAGE_URL') . $value;
        }
    }

    function getVideoAttribute($value = "")
    {
        if ($value != "" && File::exists(Config('constant.CATEGORY_VIDEO_ROOT_PATH') . $value)) {
            return  Config('constant.CATEGORY_VIDEO_URL') . $value;
        }
    }


    function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    function scopeNotDeleted($query)
    {
        return $query->where('is_deleted', 0);
    } 
}
