<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller
{
    public function show()
    {
        return view("signup");
    }

    public function register(Request $request)
    {

            // Validate the form
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'mobileNumber' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Create user
        $user = User::create([
            'full_name' => $validated['fullName'],
            'mobile_number' => $validated['mobileNumber'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student', // default role
        ]);

        // Optionally log the user in
        auth()->login($user);

        // Redirect or return success
        return redirect('/dashboard')->with('success', 'User registered successfully!');


    }
}
