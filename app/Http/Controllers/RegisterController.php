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
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'email' => 'required|string|email|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'birthday' => 'required|date',
            'location' => 'required|string'
        ];

        $messages = [
            'required' => ':attribute is required.',
            'string' => ':attribute must be a string.',
            'max' => ':attribute may not be greater than :max characters.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'username.unique' => 'This username is already taken.',
            'password.min' => 'Password must be at least :min characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'date' => ':attribute must be a valid date.'
        ];

        $attributes = [
            'name' => 'Full name',
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirmation' => 'Password confirmation',
            'birthday' => 'Birthday',
            'location' => 'Province/City'
        ];

        $validatedData = $request->validate($rules, $messages, $attributes);

        // Generate 6-digit numeric verification code (matches UI message)
        $verificationCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store verification data in cache
        Cache::put('verification_' . $request->email, [
            'code' => $verificationCode,
            'userData' => $validatedData
        ], now()->addMinutes(15));

        // Send verification email
        Mail::raw("Your verification code is: {$verificationCode}\nThis code will expire in 15 minutes.", function ($message) use ($request) {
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
        $request->validate(
            [
                'email' => 'required|email',
                'verification_code' => 'required|string'
            ],
            [
                'email.required' => 'Email is required.',
                'email.email' => 'Please enter a valid email address.',
                'verification_code.required' => 'Verification code is required.'
            ],
            [
                'email' => 'Email',
                'verification_code' => 'Verification code'
            ]
        );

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
            'birthdate' => $cachedData['userData']['birthday'],
            'location' => $cachedData['userData']['location'],
            'profile_picture' => 'profile_pictures/default.jpg',
            'role' => 'user'
        ]);

        // Clear verification cache
        Cache::forget('verification_' . $request->email);

        return response()->json([
            'status' => 'success',
            'message' => 'User registered successfully'
        ]);
    }
}
 