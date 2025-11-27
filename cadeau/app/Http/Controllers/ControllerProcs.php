<?php

namespace App\Http\Controllers;
use App\Models\cadeau;
use Illuminate\Http\Request;

class ControllerProcs extends Controller
{
    function cadeaux(){
        $cadeaux = Cadeau::simplePaginate(10);
        return view('cadeau', compact('cadeau'));
    }
}