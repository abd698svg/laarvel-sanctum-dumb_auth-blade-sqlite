<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Cookie;

class LogoutController extends Controller
{
    /**
     * Handle user logout and delete Sanctum tokens
     */
    public function store(Request $request)
    {
        // Get token from cookie (not session)
        $currentToken = $request->cookie('cookie_token'); 
        
        if (!$currentToken) {
        return redirect()->route('login.create')
            ->with('error', 'No token provided for logout');
        }

        // Delete the tokens
        // Get the current token from cookie
        $currentToken = $request->cookie('cookie_token');
    
        if ($currentToken) {
            // Find the token model
            $tokenModel = PersonalAccessToken::findToken($currentToken);
            
            if ($tokenModel) {
                // Get the USER from the token (not from $request->user())
                $user = $tokenModel->tokenable;
                
                if ($user) {
                    // Delete ALL tokens for this user
                    $tokenCount = $user->tokens()->delete();
                    
                    \Log::info("Deleted ALL {$tokenCount} tokens for user ID: {$user->id}");
                }
            }
        }    
        session()->flash('success', 'You have been logged out successfully!');
        
        return redirect('/');
    }
    
}