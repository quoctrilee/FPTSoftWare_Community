<?php

namespace Database\Factories;

use App\Models\Friend;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FriendFactory extends Factory
{
    protected $model = Friend::class;

    public function definition(): array
    {
        $user1 = User::inRandomOrder()->first() ?? User::factory()->create();
        $user2 = User::inRandomOrder()->where('id', '!=', $user1->id)->first() ?? User::factory()->create();

        return [
            'user_id' => $user1->id,
            'friend_id' => $user2->id,
        ];
    }
}