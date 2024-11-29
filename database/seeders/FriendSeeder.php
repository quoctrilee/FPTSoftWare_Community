<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Friend;

class FriendSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Friend::factory()->count(300)->create()->each(function ($friend) {
            Friend::create([
                'user_id' => $friend->friend_id,
                'friend_id' => $friend->user_id,
            ]);
        });
    }
}