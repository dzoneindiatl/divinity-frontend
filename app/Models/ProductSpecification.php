<?php 
namespace App\Models; 
use Illuminate\Support\Facades\File;
use Eloquent;
/**
 * Review Model
 */
class ProductSpecification extends Eloquent {

	
/**
 * The database table used by the model.
 *
 * @var string
 */
	protected $table = 'product_specifications';

	protected $fillable = [
        'name',
        'icon',
		'item_order'
    ];


    function getIconAttribute($value = "")
    {
        if ($value != "" && File::exists(Config('constant.SPECIFICATION_IMAGE_ROOT_PATH') . $value)) {
            return  Config('constant.SPECIFICATION_IMAGE_PATH') . $value;
        }
    }
	
}// end EmailAction class
