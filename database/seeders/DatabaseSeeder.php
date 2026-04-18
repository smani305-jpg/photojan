<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin login
        User::factory()->create([
            'name' => 'Admin User',
            'username' => 'adminuser',
            'email' => 'admin@email.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Customer login
        User::factory()->create([
            'name' => 'John Customer',
            'username' => 'johncustomer',
            'email' => 'customer@email.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // 3. Photographer login & their posts
        $mainPhotographer = User::factory()->create([
            'name' => 'Pro Photographer',
            'username' => 'prophotographer',
            'email' => 'photographer@email.com',
            'password' => bcrypt('password'),
            'role' => 'photographer',
            'bio' => 'Professional Wedding & Wildlife Photography. Capturing the beauty of ceremony and nature.',
            'location' => 'New York, USA',
        ]);
        Post::factory(6)->create(['user_id' => $mainPhotographer->id]);

        // 4. Extra photographers with varied styles
        $styles = [
            'International Wedding & Bridal Portrait Specialist',
            'Award-winning Nature & Wildlife Photographer',
            'Destination Wedding Photographer for adventurous couples',
            'Wildlife Conservationist & Professional Safari Photographer',
            'Elegant Wedding Cinematography & High-end Photography',
            'Candid Wedding Moments & Emotional Storyteller',
            'Landscape Architecture & Luxury Interior Photographer',
            'Fine Art Fashion & editorial Specialist',
            'Macro Nature Photography & Insect Life Expert',
            'Vintage Style Wedding & Retro Portrait Artist'
        ];

        foreach ($styles as $index => $style) {
            $photographer = User::factory()->create([
                'role' => 'photographer',
                'bio' => $style,
            ]);

            // Add Avatar for Photographer
            try {
                $avatarUrl = "https://i.pravatar.cc/300?u=" . $photographer->email;
                $photographer->addMediaFromUrl($avatarUrl)->toMediaCollection('avatar');
            } catch (\Exception $e) {}

            Post::factory(rand(4, 10))->create([
                'user_id' => $photographer->id,
            ]);


            // Add a story for every second photographer
            if ($index % 2 == 0) {
                Post::factory()->create([
                    'user_id' => $photographer->id,
                    'share_as_story' => true,
                    'caption' => 'Check out my latest shoot behind the scenes!',
                ]);
            }
        }


        // 5. Add more customers to balance the user base (15 more)
        User::factory(15)->create([
            'role' => 'customer',
        ]);

        // 6. Seed Interactions (Likes, Comments)
        $this->call(EngagementSeeder::class);

        // 7. Seed Messages
        $this->call(MessageSeeder::class);
    }
}


