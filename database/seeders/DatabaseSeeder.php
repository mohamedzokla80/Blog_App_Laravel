<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@bloghub.com',
            'password' => Hash::make('admin12345'),
            'is_admin' => true,
        ]);

        // Some regular users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('secret123'),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('secret123'),
            ],
            [
                'name' => 'Michael Johnson',
                'email' => 'michael@example.com',
                'password' => Hash::make('secret123'),
            ],
        ];

        foreach ($users as $u) {
            User::create($u);
        }

        // Categories
        $categories = [
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'All about coding, tips, and tutorials.',
            ],
            [
                'name' => 'Health & Fitness',
                'slug' => 'health-fitness',
                'description' => 'Guides for a healthy and active lifestyle.',
            ],
            [
                'name' => 'Food & Recipes',
                'slug' => 'food-recipes',
                'description' => 'Delicious meals, cooking tips, and kitchen hacks.',
            ],
            [
                'name' => 'Education',
                'slug' => 'education',
                'description' => 'Learning resources, study hacks, and teaching tips.',
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Entrepreneurship, finance, and market trends.',
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Discoveries, space, and technology breakthroughs.',
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);

            // Random number of posts per category (3 to 6)
            $postsCount = rand(3, 6);

            for ($i = 1; $i <= $postsCount; $i++) {
                $title = fake()->sentence(6);
                $body = fake()->paragraphs(rand(3, 6), true);

                Post::create([
                    'title' => $title,
                    'slug' => Str::slug($title . '-' . Str::random(5)),
                    'body' => $body,
                    'published_at' => now()->subDays(rand(0, 30)),
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
