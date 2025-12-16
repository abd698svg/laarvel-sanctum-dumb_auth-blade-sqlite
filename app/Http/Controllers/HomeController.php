<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Show the home page and get the token from the login/signup
    public function create(Request $request)
    {
        // Get token ONLY from query (not session)
        $currentToken = $request->query('token');
    
        if (!$currentToken) {
            // No token, redirect to login
            return redirect()->route('login.create')
                ->with('error', 'Token required');
        }
    
        return view('home', [
            'currentToken' => $currentToken, // Pass to view
        ]);
    }
}
