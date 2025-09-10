<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class RegisterController extends Controller
{

    public function showRegistrationForm()
    {
        return view('register');
    }
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users|max:255',
            'email' => 'required|string|email|unique:users|max:255',
            'password' => 'required|string|min:8|confirmed',
            'birthday' => 'required|date',
            'location' => 'required|string'
        ]);

        // Generate verification code
        $verificationCode = Str::random(6);

        // Store verification data in cache
        Cache::put('verification_' . $request->email, [
            'code' => $verificationCode,
            'userData' => $validatedData
        ], now()->addMinutes(15));

        // Send verification email
        Mail::raw("Your verification code is: {$verificationCode}", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Email Verification Code');
        });

        return response()->json([
            'status' => 'verification_required',
            'email' => $request->email
        ]);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|string'
        ]);

        $cachedData = Cache::get('verification_' . $request->email);

        if (!$cachedData) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verification session expired'
            ], 400);
        }

        if ($cachedData['code'] !== $request->verification_code) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid verification code'
            ], 400);
        }

        // Create user
        $user = User::create([
            'name' => $cachedData['userData']['name'],
            'username' => $cachedData['userData']['username'],
            'email' => $request->email,
            'password' => Hash::make($cachedData['userData']['password']),
            'birthday' => $cachedData['userData']['birthday'],
            'location' => $cachedData['userData']['location']
        ]);

        // Clear verification cache
        Cache::forget('verification_' . $request->email);

        return response()->json([
            'status' => 'success',
            'message' => 'User registered successfully'
        ]);
    }
}
