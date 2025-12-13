<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Show the home page
    public function create()
    {
        return view('home');
    }
}
