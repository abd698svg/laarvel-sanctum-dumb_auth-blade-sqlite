<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class SignupController extends Controller
{
    // Show the signup form
    public function create()
    {
        return view('signup');
    }
    
    // Handle form submission
    public function store(Request $request)
    {
        try {
            // Validate the form data
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6'
            ]);
            }
       catch (ValidationException $e) {

            // You can see the error details here
            $errors = $e->errors();
            $errorMessages = $e->getMessage();

            // Return built in laravel error
            Response::HTTP_UNPROCESSABLE_ENTITY;
            }
        
        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        // Create and store token
        $token = $user->createToken('signup_token')->plainTextToken; // REQUIRES personal_access_tokens table
        
        $cookie = cookie('cookie_token', $token, 60 * 24 * 7, null, null, true, true);

        // Store ONLY success message in session
        session()->flash('success', 'User created successfully!');
        
        // Redirect back to form
        return redirect()->route('home.create')
            ->withCookie($cookie);
    }
}