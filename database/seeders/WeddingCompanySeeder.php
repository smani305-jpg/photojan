<?php

namespace Database\Seeders;

use App\Models\MarketplaceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class WeddingCompanySeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Thiruvananthapuram', 'Kollam', 'Pathanamthitta', 'Alappuzha', 
            'Kottayam', 'Idukki', 'Ernakulam', 'Thrissur', 
            'Palakkad', 'Malappuram', 'Kozhikode', 'Wayanad', 
            'Kannur', 'Kasaragod'
        ];

        $companies = [
            [
                'title' => 'Elite Weddings & Events',
                'category' => 'Planners',
                'description' => 'Luxury wedding planning and coordination services. We handle everything from concept to execution.',
                'price' => 50000.00,
            ],
            [
                'title' => 'Floral Dreams Decor',
                'category' => 'Decor',
                'description' => 'Exquisite floral arrangements and stage decorations for your special day.',
                'price' => 25000.00,
            ],
            [
                'title' => 'Royal Taste Catering',
                'category' => 'Catering',
                'description' => 'Traditional and multi-cuisine catering services with premium hospitality.',
                'price' => 750.00,
            ],
            [
                'title' => 'Glamour Studio Makeup',
                'category' => 'Makeup Artist',
                'description' => 'Professional bridal makeup and grooming services by certified artists.',
                'price' => 15000.00,
            ],
            [
                'title' => 'The Grand Ballroom',
                'category' => 'Venue',
                'description' => 'Spacious and elegant venue for weddings and receptions with ample parking.',
                'price' => 100000.00,
            ],
            [
                'title' => 'Light & Sound Masters',
                'category' => 'Rental',
                'description' => 'Professional lighting and sound equipment rentals for event management.',
                'price' => 12000.00,
            ],
            [
                'title' => 'Melody Junction',
                'category' => 'Music',
                'description' => 'Live bands and DJ services to make your wedding celebration unforgettable.',
                'price' => 20000.00,
            ],
            [
                'title' => 'Signature Event Planners',
                'category' => 'Planners',
                'description' => 'Modern wedding planning with a focus on creative themes and unique experiences.',
                'price' => 45000.00,
            ],
            [
                'title' => 'Velvet Touch Decor',
                'category' => 'Decor',
                'description' => 'Premium stage and venue decoration using high-quality fabrics and lighting.',
                'price' => 30000.00,
            ],
            [
                'title' => 'Gourmet Delights',
                'category' => 'Catering',
                'description' => 'Specializing in traditional Kerala Sadya and international fusion dishes.',
                'price' => 600.00,
            ],
            [
                'title' => 'Bride & Bloom Makeup',
                'category' => 'Makeup Artist',
                'description' => 'Specialized bridal packages including hair styling and saree draping.',
                'price' => 12000.00,
            ],
            [
                'title' => 'Heritage Garden Venue',
                'category' => 'Venue',
                'description' => 'Outdoor garden venue perfect for eco-friendly and traditional weddings.',
                'price' => 80000.00,
            ],
            [
                'title' => 'Pro Sound Rentals',
                'category' => 'Rental',
                'description' => 'High-end audio systems and LED screen rentals for grand events.',
                'price' => 15000.00,
            ],
            [
                'title' => 'Symphony Live Band',
                'category' => 'Music',
                'description' => 'Experienced live band performing classical and contemporary hits.',
                'price' => 18000.00,
            ],
        ];

        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($districts as $index => $district) {
            $company = $companies[$index];
            $user = $users->random();

            $item = MarketplaceItem::create([
                'user_id' => $user->id,
                'type' => 'wedding_company',
                'title' => $company['title'],
                'category' => $company['category'],
                'description' => $company['description'],
                'price' => $company['price'],
                'location' => $district,
                'contact_number' => '9' . rand(000000000, 999999999),
                'status' => 'active',
            ]);

            // Add dummy image
            $category = strtolower(str_replace(' ', '-', $company['category']));
            $item->addMediaFromUrl("https://loremflickr.com/800/600/wedding,{$category}")
                 ->toMediaCollection('marketplace_images');
        }
    }
}
