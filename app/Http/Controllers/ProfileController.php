<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function edit() {
        return view('auth.profile', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request) {
        $user = auth()->user();

        $data = $request->validate([
            'username'  => 'required|string|max:255|unique:users,username,' . $user->id,
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'address'   => 'required|string',
        ]);

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}
