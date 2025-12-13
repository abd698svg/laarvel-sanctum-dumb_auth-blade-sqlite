<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogoutController extends Controller
{
    // Handle logout (destroy Sanctum token)
    public function store(Request $request)
    {
         $tokenValue = session('auth_token');
        
        if ($tokenValue) {
            // Find the token model
            $tokenModel = \Laravel\Sanctum\PersonalAccessToken::findToken($tokenValue);
            
            if ($tokenModel) {
                // Delete the specific token
                $tokenModel->delete();
                
                // Clear token from session
                $request->session()->forget(['auth_token']);
            }
        }
        
        session()->flash('success', 'Logged out successfully!');
        
        return redirect('/');
    }
}
