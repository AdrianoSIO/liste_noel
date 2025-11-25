<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerPage extends Controller
{
    public function show($page)
    {
        if (view()->exists($page)) {
            return view($page);
        }
        abort(404);
    }
}
