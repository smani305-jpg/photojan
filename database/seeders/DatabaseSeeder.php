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

        // 4. Extra photographers with Wedding and Wildlife themes
        $styles = [
            'International Wedding & Bridal Portrait Specialist',
            'Award-winning Nature & Wildlife Photographer',
            'Destination Wedding Photographer for adventurous couples',
            'Wildlife Conservationist & Professional Safari Photographer',
            'Elegant Wedding Cinematography & High-end Photography'
        ];

        foreach ($styles as $index => $style) {
            $photographer = User::factory()->create([
                'role' => 'photographer',
                'bio' => $style,
            ]);

            Post::factory(rand(5, 8))->create([
                'user_id' => $photographer->id,
            ]);
        }
    }
}
