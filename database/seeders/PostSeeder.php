<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories = Category::pluck('id');

        if($categories->isEmpty())
        {
            return;
        }

        Post::factory(30)->create([
            'user_id' => 1
        ])->each(function ($post) use ($categories) {
            $randCat = $categories->random(rand(2, 3));

            $post->categories()->attach($randCat);
        });
    }
}
