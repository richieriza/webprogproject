<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function showRegisterForm() {
            return view('auth.register');
        }

    public function register(Request $request) {
        $data = $request->validate([
            'username'  => 'required|string|max:255|unique:users,username',
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8',
            'address'   => 'required|string',
        ]);

        $user = User::create([
            'username'  => $data['username'],
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
            'password'  => bcrypt($data['password']),
            'address'   => $data['address'],
            'role'      => 'member',
        ]);
        Auth::login($user);
        
        return redirect()->intended('/home')->with(
            'success', 'Registration successful. Welcome to TokAPedia!'
        );
    }

    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'login' => 'Email/Username or password is incorrect.',
        ])->withInput($request->only('login'));
    }

    public function logout(Request $request) {
        Auth::logout();
        return redirect()->intended('/login');
    }
}
