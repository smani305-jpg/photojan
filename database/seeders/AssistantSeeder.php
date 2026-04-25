<?php

namespace Database\Seeders;

use App\Models\MarketplaceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssistantSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Thiruvananthapuram', 'Kollam', 'Pathanamthitta', 'Alappuzha', 
            'Kottayam', 'Idukki', 'Ernakulam', 'Thrissur', 
            'Palakkad', 'Malappuram', 'Kozhikode', 'Wayanad', 
            'Kannur', 'Kasaragod'
        ];

        $assistants = [
            [
                'title' => 'Experienced Light Boy',
                'category' => 'Light Boy',
                'description' => '5 years of experience in indoor and outdoor wedding lighting. Proficient with Godox and Elinchrom systems.',
                'price' => 1200.00,
            ],
            [
                'title' => 'Second Photographer (Candid)',
                'category' => 'Second Photographer',
                'description' => 'Available for candid photography support. Owns Sony A7III with premium primes.',
                'price' => 5000.00,
            ],
            [
                'title' => 'Video Assistant / Gimbal Op',
                'category' => 'Videographer Assistant',
                'description' => 'Expert in DJI Ronin handling and focus pulling. Available for full-day shoots.',
                'price' => 2500.00,
            ],
            [
                'title' => 'Certified Drone Operator',
                'category' => 'Drone Operator',
                'description' => 'Professional aerial shots for weddings and events. DJI Mavic 3 owner.',
                'price' => 4000.00,
            ],
            [
                'title' => 'On-site Photo Editor',
                'category' => 'Editor',
                'description' => 'Fast turnaround for social media teasers and same-day edits. Proficient in Lightroom/LumaFusion.',
                'price' => 3000.00,
            ],
            [
                'title' => 'Junior Assistant / Light Boy',
                'category' => 'Light Boy',
                'description' => 'Hardworking and punctual. Basic knowledge of reflectors and flash setups.',
                'price' => 800.00,
            ],
            [
                'title' => 'Traditional Video Support',
                'category' => 'Videographer Assistant',
                'description' => 'Experienced in traditional video coverage and tripod handling.',
                'price' => 2000.00,
            ],
            [
                'title' => 'Portrait Assistant',
                'category' => 'Light Boy',
                'description' => 'Specialized in outdoor portrait lighting and equipment management.',
                'price' => 1500.00,
            ],
            [
                'title' => 'Backup Body Photographer',
                'category' => 'Second Photographer',
                'description' => 'Provides wide-angle coverage and guest interaction shots.',
                'price' => 3500.00,
            ],
            [
                'title' => 'Lighting & Reflector Specialist',
                'category' => 'Light Boy',
                'description' => 'Expert in natural light management and high-speed sync setups.',
                'price' => 1800.00,
            ],
            [
                'title' => 'Assistant Drone Pilot',
                'category' => 'Drone Operator',
                'description' => 'Assists in flight planning and battery management. Basic flying skills.',
                'price' => 2000.00,
            ],
            [
                'title' => 'Wedding Teaser Editor',
                'category' => 'Editor',
                'description' => 'Specialized in 60-second Instagram reels and high-energy trailers.',
                'price' => 3500.00,
            ],
            [
                'title' => 'Studio Light Boy',
                'category' => 'Light Boy',
                'description' => 'Available for studio sessions. Familiar with all major studio strobe brands.',
                'price' => 1000.00,
            ],
            [
                'title' => 'Event Tech Assistant',
                'category' => 'Videographer Assistant',
                'description' => 'Handles live streaming setups and multi-cam coordination.',
                'price' => 3000.00,
            ],
        ];

        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($districts as $index => $district) {
            $assistant = $assistants[$index];
            $user = $users->random();

            $item = MarketplaceItem::create([
                'user_id' => $user->id,
                'type' => 'assistant',
                'title' => $assistant['title'],
                'category' => $assistant['category'],
                'description' => $assistant['description'],
                'price' => $assistant['price'],
                'location' => $district,
                'contact_number' => '8' . rand(000000000, 999999999),
                'status' => 'active',
            ]);

            // Add dummy image
            $category = strtolower(str_replace(' ', '-', $assistant['category']));
            $item->addMediaFromUrl("https://i.pravatar.cc/800?u=" . urlencode($assistant['title']))
                 ->toMediaCollection('marketplace_images');
        }
    }
}
