<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        // Tải avatar từ internet (Picsum) khi seed; có timeout và fallback an toàn
        $storagePath = storage_path('app/public/profile_pictures');
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0775, true);
        }

        $profilePictureRelativePath = null;
        $size = 200;
        $randomSeed = Str::random(8);
        $imageUrl = "https://picsum.photos/seed/{$randomSeed}/{$size}/{$size}";

        $context = stream_context_create([
            'http' => [ 'timeout' => 5 ],
            'https' => [ 'timeout' => 5 ],
        ]);

        $imageBinary = @file_get_contents($imageUrl, false, $context);
        if ($imageBinary !== false && strlen($imageBinary) > 0) {
            $imageName = Str::random(10) . '.jpg';
            $destinationPath = $storagePath . DIRECTORY_SEPARATOR . $imageName;
            if (@file_put_contents($destinationPath, $imageBinary) !== false) {
                $profilePictureRelativePath = 'profile_pictures/' . $imageName;
            }
        }

        // Tránh trùng với user cố định từ CustomerFactory
        $reservedUsername = 'quoctrilee';
        $reservedEmail = 'trilq.05@gmail.com';

        $username = $this->faker->unique()->userName;
        while ($username === $reservedUsername) {
            $username = $this->faker->unique()->userName;
        }

        $email = $this->faker->unique()->safeEmail;
        while ($email === $reservedEmail) {
            $email = $this->faker->unique()->safeEmail;
        }

        return [
            'name' => $this->faker->name,
            'username' => $username,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'profile_picture' => $profilePictureRelativePath,
            'bio' => $this->faker->text,
            'birthdate' => $this->faker->date,
            'location' => $this->faker->city,
            'role' => 'user',
        ];
    }
}