<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', function (Request $request) {
    $email = $request->email;
    $password = $request->password;

    $user = User::firstOrCreate([
        'email' => $email
    ], [
        'password' => Hash::make($password)
    ]);

    $token = $user->createToken('token')->plainTextToken;

    return response()->json(['token' => $token]);
});
