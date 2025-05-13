<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homecontoller extends Controller
{
    //
    public function index(){
        return view('home');
    }
}
