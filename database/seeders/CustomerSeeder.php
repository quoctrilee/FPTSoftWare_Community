<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tránh tạo trùng nếu seed nhiều lần
        $email = 'trilq.05@gmail.com';
        $username = 'quoctrilee';

        if (!User::where('email', $email)->orWhere('username', $username)->exists()) {
            // Tải ảnh avatar ngẫu nhiên và lưu vào storage public
            $imageUrl = 'https://picsum.photos/200/200';
            $imageContents = @file_get_contents($imageUrl) ?: '';
            $imageName = Str::random(10) . '.jpg';
            if ($imageContents !== '') {
                Storage::disk('public')->put('profile_pictures/' . $imageName, $imageContents);
            }

            User::create([
                'name' => 'Lê Quốc Trí',
                'username' => $username,
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make('quoctridz123'),
                'profile_picture' => $imageContents !== '' ? 'profile_pictures/' . $imageName : null,
                'bio' => 'hello',
                'birthdate' => '2005-01-17',
                'location' => 'Quảng Nam',
            ]);
        }
    }
}