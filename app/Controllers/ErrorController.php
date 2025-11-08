<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ErrorController extends BaseController
{
    public function unauthorized()
    {
        return view('errors/unauthorized');
    }
}
