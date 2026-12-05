<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/dev-login/{role}', function ($role) {
    Auth::login(User::where('role', $role)->firstOrFail());
    return redirect('/test');
});
Route::get('/dev-logout', function () {
    Auth::logout();
    return redirect('/test');
});

// STUB (nanti ganti)
Route::post('/cart', fn () => redirect('/')->with('success', 'Added to cart (stub)'))
    ->name('cart.add');
