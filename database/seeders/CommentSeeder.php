<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find users id but 1
        $regularUsers = User::where('id', '!=', 1)->pluck('id');

        if ($regularUsers->isEmpty()) {
            return;
        }

        $posts = Post::all();

        foreach ($posts as $post) {
            $numberComments = rand(0, $regularUsers->count());

            if ($numberComments > 0) {
                $commentUsers = $regularUsers->random($numberComments);

                foreach ($commentUsers as $userId) {
                    Comment::factory()->create([
                        'user_id' => $userId,
                        'post_id' => $post->id
                    ]);
                }
            }
        }
    }
}
