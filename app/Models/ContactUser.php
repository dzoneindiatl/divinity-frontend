<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUser extends Model
{
    public $table = 'contact_users';

    protected $guarded = ['id'];
}
