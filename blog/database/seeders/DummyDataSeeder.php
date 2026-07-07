<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Authors
        $authorRole = Role::where('slug', 'author')->first();
        $authors = User::factory(3)->create()->each(function ($user) use ($authorRole) {
            $user->roles()->attach($authorRole);
        });

        // Create Subscriber
        $subscriberRole = Role::where('slug', 'subscriber')->first();
        $subscribers = User::factory(5)->create()->each(function ($user) use ($subscriberRole) {
            $user->roles()->attach($subscriberRole);
        });

        // Create Categories and Tags
        Category::factory(10)->create();
        Tag::factory(15)->create();

        // Create Posts for Authors
        $authors->each(function ($author) {
            Post::factory(5)->create([
                'user_id' => $author->id,
                'category_id' => Category::inRandomOrder()->first()->id,
            ])->each(function ($post) {
                // Attach random tags
                $post->tags()->attach(Tag::inRandomOrder()->limit(3)->pluck('id'));
                
                // Add Comments
                Comment::factory(3)->create([
                    'post_id' => $post->id,
                ]);
            });
        });
    }
}