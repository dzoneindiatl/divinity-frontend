<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

abstract class Controller
{
    public function __construct()
    {
        if (! request()->hasCookie('browser_id')) {
            $browserId = Str::uuid()->toString();
            // Queue cookie (added to response later)
            cookie()->queue(cookie('browser_id', $browserId, 60 * 24 * 365));
        }
    }
}
