<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function saveUser(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
           'password' => 'required|string|min:6',

        ]);

        $user = User::create($validatedData);
$imagePath = null;
        if ($request->hasFile('avatar')) {
            $imagePath = $request->file('avatar')->store('avatars', 'public');
        }
        // Optionally, you can create a profile for the user here
        $user->profile()->create([
            'bio' => $request->input('bio'),
            'avatar' => $imagePath,
        ]);
      return redirect('/profiles')->with('success', 'User registered successfully!');

    }
}
