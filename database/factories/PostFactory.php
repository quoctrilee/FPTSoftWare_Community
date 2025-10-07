<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        // Tải ảnh từ internet (Picsum) khi seed; có timeout và fallback an toàn
        $storagePath = storage_path('app/public/post_images');
        if (!is_dir($storagePath)) {
            mkdir($storagePath, 0775, true);
        }

        $imageRelativePath = null;
        $width = 800;
        $height = 600;
        $randomSeed = Str::random(8);
        $imageUrl = "https://picsum.photos/seed/{$randomSeed}/{$width}/{$height}";

        $context = stream_context_create([
            'http' => [ 'timeout' => 5 ],
            'https' => [ 'timeout' => 5 ],
        ]);

        $imageBinary = @file_get_contents($imageUrl, false, $context);
        if ($imageBinary !== false && strlen($imageBinary) > 0) {
            $imageName = Str::random(10) . '.jpg';
            $destinationPath = $storagePath . DIRECTORY_SEPARATOR . $imageName;
            if (@file_put_contents($destinationPath, $imageBinary) !== false) {
                $imageRelativePath = 'post_images/' . $imageName;
            }
        }

        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'content' => $this->faker->paragraph,
            'image' => $imageRelativePath, // Lưu đường dẫn ảnh vào cơ sở dữ liệu (có thể null nếu tải lỗi)
            'file' => $this->faker->filePath(),
        ];
    }
}