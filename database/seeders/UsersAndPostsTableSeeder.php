<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersAndPostsTableSeeder extends Seeder
{
    public function run()
    {
        User::factory()
            ->count(200)
            ->has(Post::factory()->count(5))
            ->create();
    }
}
