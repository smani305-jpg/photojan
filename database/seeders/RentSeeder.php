<?php

namespace Database\Seeders;

use App\Models\MarketplaceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class RentSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Thiruvananthapuram', 'Kollam', 'Pathanamthitta', 'Alappuzha', 
            'Kottayam', 'Idukki', 'Ernakulam', 'Thrissur', 
            'Palakkad', 'Malappuram', 'Kozhikode', 'Wayanad', 
            'Kannur', 'Kasaragod'
        ];

        $rentals = [
            [
                'title' => 'Sony FE 70-200mm f/2.8 GM OSS II',
                'category' => 'Lens',
                'description' => 'The ultimate telephoto zoom lens. Pristine condition, perfect for weddings and portraits.',
                'price' => 2500.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Sony A7IV Mirrorless Body',
                'category' => 'Camera',
                'description' => 'Latest hybrid camera from Sony. 33MP sensor, excellent low light performance.',
                'price' => 3000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'Manfrotto 055 Carbon Fiber Stand',
                'category' => 'Stand',
                'description' => 'Ultra-stable professional tripod. Perfect for heavy camera setups.',
                'price' => 500.00,
                'condition' => 'Excellent',
            ],
            [
                'title' => 'Godox V1 Flash for Sony',
                'category' => 'Flash',
                'description' => 'Round head camera flash with natural fall-off. Fast recycle time.',
                'price' => 800.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Canon EOS R5 Body',
                'category' => 'Camera',
                'description' => 'High-resolution flagship camera. 45MP sensor, 8K video.',
                'price' => 4500.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Canon RF 28-70mm f/2L USM',
                'category' => 'Lens',
                'description' => 'Fastest standard zoom lens. Incredible sharpness and bokeh.',
                'price' => 3500.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Profoto B10X Plus Flash',
                'category' => 'Flash',
                'description' => 'Premium off-camera flash. Incredible light quality and consistency.',
                'price' => 3000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'C-Stand with Boom Arm',
                'category' => 'Stand',
                'description' => 'Heavy duty lighting stand with extension arm. Essential for studio work.',
                'price' => 400.00,
                'condition' => 'Good',
            ],
            [
                'title' => 'Nikon Z9 Flagship Camera',
                'category' => 'Camera',
                'description' => 'High-speed professional camera. 8K video, internal recording.',
                'price' => 5500.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Sigma 85mm f/1.4 DG DN Art',
                'category' => 'Lens',
                'description' => 'The perfect portrait lens. Creamy background blur and high resolution.',
                'price' => 1800.00,
                'condition' => 'Excellent',
            ],
            [
                'title' => 'Godox AD200Pro Flash',
                'category' => 'Flash',
                'description' => 'Compact and powerful pocket flash. Versatile head options.',
                'price' => 1200.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Benro Video Tripod Stand',
                'category' => 'Stand',
                'description' => 'Fluid head video tripod for smooth pans and tilts.',
                'price' => 1000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'Sony A7SIII Video King',
                'category' => 'Camera',
                'description' => 'Low light monster. 4K 120fps recording, 10-bit color.',
                'price' => 4000.00,
                'condition' => 'Good',
            ],
            [
                'title' => 'Sony FE 35mm f/1.4 GM',
                'category' => 'Lens',
                'description' => 'Compact and sharp wide-angle lens. Great for street and wedding coverage.',
                'price' => 1500.00,
                'condition' => 'Excellent',
            ],
        ];

        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($districts as $index => $district) {
            $rental = $rentals[$index];
            $user = $users->random();

            $item = MarketplaceItem::create([
                'user_id' => $user->id,
                'type' => 'rent',
                'title' => $rental['title'],
                'category' => $rental['category'],
                'description' => $rental['description'],
                'price' => $rental['price'],
                'condition' => $rental['condition'],
                'location' => $district,
                'contact_number' => '7' . rand(000000000, 999999999),
                'status' => 'active',
            ]);

            // Add dummy image
            try {
                $categoryImages = [
                    'Camera' => 'camera.png',
                    'Lens' => 'lens.png',
                    'Stand' => 'stand.png',
                    'Flash' => 'flash.png'
                ];
                
                $imageName = $categoryImages[$rental['category']] ?? 'camera.png';
                $imagePath = public_path("images/dummy/{$imageName}");
                
                if (file_exists($imagePath)) {
                    $item->addMedia($imagePath)
                         ->preservingOriginal()
                         ->toMediaCollection('marketplace_images');
                } else {
                    // Fallback to placeholder if file missing
                    $item->addMediaFromUrl("https://loremflickr.com/800/600/photography,gear")
                         ->toMediaCollection('marketplace_images');
                }
            } catch (\Exception $e) {
                \Log::warning("Failed to add media to rent item: " . $e->getMessage());
            }
        }
    }
}
