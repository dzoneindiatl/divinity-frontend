<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstagramSliders extends Model
{
    use SoftDeletes;

    public $table = 'instagram_sliders';
}
