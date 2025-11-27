<?php

namespace App\Http\Controllers;
use App\Models\cadeau;
use Illuminate\Http\Request;

class ControllerPage extends Controller
{
    public function home($page)
    {
        
            return view('home');
            
    }
    public function cadeau(){
        $cadeaux = Cadeau::simplePaginate(10);
        return view('pages.cadeau', compact('pages.cadeau'));
    }
    
}
