<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class LogoutController extends Controller
{
    /**
     * Handle user logout and delete Sanctum tokens
     */
    public function store(Request $request)
    {
        // Get token from REQUEST (not session)
        $currentToken = $request->input('currentToken'); // blade form submission 
        
        if (!$currentToken) {
        return redirect()->route('login.create')
            ->with('error', 'No token provided for logout');
        }

        // Delete the token
        $tokenModel = \Laravel\Sanctum\PersonalAccessToken::findToken($currentToken);
    
        if ($tokenModel) {
            $tokenModel->delete();
            $message = 'Logged out successfully!';
        } else {
            $message = 'Token not found (already logged out?)';
        }
        
        session()->flash('success', 'You have been logged out successfully!');
        
        return redirect('/');
    }
    
}