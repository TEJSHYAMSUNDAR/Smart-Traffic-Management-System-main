<?php

// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;  // Import Hash facade

class AuthController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Handle login request
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        // Retrieve the user by email
        $user = User::where('email', $request->email)->first();
    
        // Verify password and check if user exists
        if ($user && Hash::check($request->password, $user->password)) {
            // Authenticate the user using Laravel's Auth system
            Auth::login($user);
    
            // Redirect to the dashboard after login
            return redirect()->route('भारतीयमार्गसुरक्षाव्यवस्था');
        } else {
            // Failed login, redirect back with error message
            return redirect()->route('login')->withErrors('Invalid credentials');
        }
    }

    // Show the dashboard
    public function dashboard()
    {
        return view('dashboard');
    }

    // Handle logout
    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login');
    }

    // Show the sign-up form
    public function showSignUpForm()
    {
        return view('signup');
    }

    // Handle sign-up request
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',  // Added confirmation
        ]);

        // Create a new user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);  // Hash the password
        $user->save();

        // Automatically log the user in
        session(['user' => $user->name]);

        return redirect()->route('भारतीयमार्गसुरक्षाव्यवस्था');
    }
}
