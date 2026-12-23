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
        Comment::query()->delete();
        Post::query()->delete();
        Category::query()->delete();
        User::query()->delete();

        // 1. Create the local account and a small set of authors
        $mainUser = User::factory()->create([
            'name' => 'John Emmanuel Henry',
            'email' => 'henry@example.com',
            'password' => bcrypt('password'),
        ]);

        $otherUsers = collect([
            ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com'],
            ['name' => 'David Adebayo', 'email' => 'david@example.com'],
        ])->map(fn (array $author) => User::factory()->create([
            'name' => $author['name'],
            'email' => $author['email'],
            'password' => bcrypt('password'),
        ]));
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

        $articles = [
            ['How to Build Accessible Websites with Modern HTML', 'Web Development', 'Accessibility should be a foundation, not an afterthought. Learn how semantic HTML, keyboard navigation, clear focus states, and thoughtful labels can make a website usable for everyone.'],
            ['A Practical Guide to Git Branching for Student Teams', 'Software Engineering', 'Good version control habits make team projects easier to manage. This guide explains feature branches, clear commit messages, code review, and conflict resolution for collaborative development.'],
            ['Getting Started with Artificial Intelligence in Your Projects', 'Artificial Intelligence', 'Artificial intelligence is becoming easier to add to everyday applications. Explore useful starting points, responsible use, common limitations, and how to evaluate an AI feature before deploying it.'],
            ['Building Better Study Routines for the Computer Science Semester', 'Campus Tech', 'Strong study routines help students balance lectures, assignments, and personal projects. Discover a simple system for planning focused sessions, reviewing notes, and tracking progress.'],
            ['What Employers Look for in a Modern Technology Portfolio', 'Career & Internships', 'A strong portfolio shows more than finished projects. Employers look for clear explanations, clean code, thoughtful testing, and evidence that you can work through real problems.'],
            ['Responsive Design Patterns for Mobile-First Applications', 'Web Development', 'Responsive interfaces need to work across many screen sizes. Learn a practical approach to fluid layouts, flexible grids, readable typography, and touch-friendly controls.'],
            ['Writing Clean APIs with Laravel and REST Principles', 'Software Engineering', 'A clean API is predictable, consistent, and easy to consume. This article covers resource naming, HTTP methods, validation, status codes, pagination, and API documentation.'],
            ['Understanding Machine Learning Models Without the Hype', 'Artificial Intelligence', 'Machine learning is a useful tool, but it is not magic. Learn the difference between training and inference, where data quality matters, and why every model needs careful evaluation.'],
            ['Using Campus Resources to Start a Successful Tech Project', 'Campus Tech', 'Libraries, laboratories, mentors, and student communities can accelerate a new project. Find a practical way to combine these resources with a clear scope and realistic milestones.'],
            ['Preparing for Your First Software Engineering Internship', 'Career & Internships', 'Internship preparation goes beyond technical interviews. Improve your communication, understand version control, practice debugging, and learn how to describe the work you have completed.'],
            ['Performance Basics Every Front-End Developer Should Know', 'Web Development', 'A fast interface improves trust and usability. Start with browser fundamentals, image optimization, efficient CSS, loading strategies, and simple performance measurements.'],
            ['How to Review Code Constructively as a Student Developer', 'Software Engineering', 'Effective code reviews improve both software and teamwork. Learn how to explain issues clearly, ask better questions, and keep feedback focused on behavior and maintainability.'],
            ['Designing an AI Study Assistant Responsibly', 'Artificial Intelligence', 'An AI study assistant should support learning rather than replace it. Consider privacy, accuracy, user expectations, source transparency, and how to provide helpful limits.'],
            ['Campus Networking: Building Useful Professional Connections', 'Career & Internships', 'Professional networking is about genuine conversations and mutual support. Discover simple ways to connect with peers, lecturers, alumni, and working professionals.'],
            ['Planning a Secure Final-Year Web Application', 'Campus Tech', 'Security belongs in the project from the first design session. This guide outlines authentication, authorization, validation, secure secrets, and simple threat modeling for final-year work.'],
        ];

        foreach ($articles as $index => [$title, $categoryName, $body]) {
            $isPublished = $index < 12;
            $category = $categories->first(fn (Category $item) => $item->name === $categoryName);
            $post = Post::create([
                'user_id' => $allUsers->random()->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => Str::slug($title).'-'.($index + 1),
                'body' => $body."\n\n".$body.' In practice, document each decision, test the important cases, and continue improving the result as feedback becomes available.',
                'status' => $isPublished ? 'published' : 'draft',
                'published_at' => $isPublished ? now()->subDays(($index % 30) + 1) : null,
            ]);

            if ($isPublished) {
                $commentBodies = [
                    'This was practical and easy to understand. I will apply these ideas to my next project.',
                    'The examples made the concept much clearer. Thank you for sharing.',
                    'I like the emphasis on testing and thoughtful implementation.',
                ];
                foreach (array_slice($commentBodies, 0, ($index % 3) + 1) as $commentBody) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $allUsers->random()->id,
                        'body' => $commentBody,
                    ]);
                }
            }
        }
    }
}
