<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class HomeController extends Controller
{
    // Show the home page and get the token from the login/signup
    public function create(Request $request)
    {
        // Get token ONLY from cookie
        $currentToken = $request->cookie('cookie_token'); 
    
        if (!$currentToken) {
            // No token, redirect to login
            return redirect()->route('login.create')
                ->with('error', 'Token required');
        }
        // i dont think passing a token to a view is safe
        return view('home', [
            'cookie_token' => $currentToken, // Pass to view
        ]);
    }
}
