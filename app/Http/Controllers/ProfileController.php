<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function show(Request $request)
    {

        $user = $request->user();
        return view("profile", compact('user'));
    }


    public function update(Request $request)
    {

        $user = $request->user();

        $validated=$request->validate([
            'full_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
        ]);


        $user->update($validated);
        return redirect('/profile');
    }
}
