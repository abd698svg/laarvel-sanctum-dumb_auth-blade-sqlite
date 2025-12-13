<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\HasApiTokens;

class LoginController extends Controller
{
    // Show the login form
    public function create()
    {
        return view('login');
    }
    
    // Handle login form submission with Sanctum token
    public function store(Request $request)
    {
        try {
            // Validate the form data
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
        } catch (ValidationException $e) {
            // Return validation errors
            return back()
                ->withErrors($e->errors())
                ->withInput($request->except('password'));
        }
        
        // Find the user by email
        $user = User::where('email', $validated['email'])->first();
        
        // Check if user exists and password is correct
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Invalid credentials provided.'])
                ->withInput($request->except('password'));
        }
        
        // Create Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;
        
        // Store the PLAIN token in session
        session(['auth_token' => $token]);
        
        // Log the user in (for web authentication)
        Auth::login($user, $request->filled('remember'));
        
        // Flash success message
        session()->flash('success', 'Login successful!');
        
        // Redirect to home with cookie
        return redirect('/home');
    }
}
/*
    // Handle logout (destroy Sanctum token)
    public function destroy(Request $request)
    {
        // Get the current user
        $user = $request->user();
        
        // Revoke the current token
        if ($user) {
            $user->currentAccessToken()->delete();
        }
        
        // Logout from web session
        Auth::logout();
        
        // Clear session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Remove token cookie
        $cookie = cookie()->forget('sanctum_token');
        
        session()->flash('success', 'Logged out successfully!');
        
        return redirect('/')->withCookie($cookie);
    }
    
    // API Login method (returns JSON with token)
    public function apiLogin(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $e->errors()
            ], 422);
        }
        
        $user = User::where('email', $validated['email'])->first();
        
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'error' => 'Invalid credentials'
            ], 401);
        }
        
        // Create token
        $token = $user->createToken('api_token')->plainTextToken;
        
        return response()->json([
            'success' => true,
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ]
        ]);
    }
    
    // API Logout method
    public function apiLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
    
    // Check authentication status
    public function checkAuth(Request $request)
    {
        if (Auth::check()) {
            return response()->json([
                'authenticated' => true,
                'user' => Auth::user()
            ]);
        }
        
        return response()->json([
            'authenticated' => false
        ]);
    }
        */

    