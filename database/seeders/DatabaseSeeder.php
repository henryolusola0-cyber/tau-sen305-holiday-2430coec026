<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create your main login account + 2 extra test users
        $mainUser = User::factory()->create([
            'name' => 'John Emmanuel Henry',
            'email' => 'henry@example.com',
            'password' => bcrypt('password'),
        ]);

        $otherUsers = User::factory(2)->create();
        $allUsers = $otherUsers->prepend($mainUser);

        // 2. Create 5 blog categories
        $categoryNames = [
            'Web Development',
            'Software Engineering',
            'Artificial Intelligence',
            'Campus Tech',
            'Career & Internships',
        ];

        $categories = collect($categoryNames)->map(function ($name) {
            return Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        });

        // 3. Create 12 published posts and 3 draft posts
        foreach (range(1, 15) as $index) {
            $title = fake()->sentence(6);
            $isPublished = $index <= 12;

            $post = Post::create([
                'user_id' => $allUsers->random()->id,
                'category_id' => $categories->random()->id,
                'title' => rtrim($title, '.'),
                'slug' => Str::slug($title) . '-' . $index,
                'body' => fake()->paragraphs(4, true),
                'status' => $isPublished ? 'published' : 'draft',
                'published_at' => $isPublished ? now()->subDays(rand(1, 30)) : null,
            ]);

            // 4. Add 2 to 4 comments on each published post
            if ($isPublished) {
                foreach (range(1, rand(2, 4)) as $c) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $allUsers->random()->id,
                        'body' => fake()->sentence(12),
                    ]);
                }
            }
        }
    }
}
