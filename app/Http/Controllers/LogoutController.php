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

        // Delete the tokens
        // Get the current token from form
        $currentToken = $request->input('currentToken');
    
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