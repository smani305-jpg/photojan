<?php

namespace Database\Seeders;

use App\Models\MarketplaceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class SellSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Thiruvananthapuram', 'Kollam', 'Pathanamthitta', 'Alappuzha', 
            'Kottayam', 'Idukki', 'Ernakulam', 'Thrissur', 
            'Palakkad', 'Malappuram', 'Kozhikode', 'Wayanad', 
            'Kannur', 'Kasaragod'
        ];

        $items = [
            [
                'title' => 'Canon EOS R6 Mark II Body',
                'category' => 'Camera',
                'description' => 'Brand new sealed pack. Full warranty available. Best hybrid camera for professionals.',
                'price' => 220000.00,
                'condition' => 'New',
            ],
            [
                'title' => 'Sony 24-70mm f/2.8 GM II',
                'category' => 'Lens',
                'description' => 'Used for 3 months only. Pristine condition with all original accessories and box.',
                'price' => 185000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'Vanguard Alta Pro Tripod',
                'category' => 'Stand',
                'description' => 'Sturdy tripod with multi-angle column. Great for macro and landscape.',
                'price' => 12000.00,
                'condition' => 'Excellent',
            ],
            [
                'title' => 'Godox AD400Pro Witstro',
                'category' => 'Flash',
                'description' => 'Powerful outdoor strobe. Battery life is excellent. Selling due to upgrade.',
                'price' => 45000.00,
                'condition' => 'Good',
            ],
            [
                'title' => 'Nikon Z6 II with 24-70mm Lens',
                'category' => 'Camera',
                'description' => 'Complete kit with extra battery and 64GB XQD card. Low shutter count.',
                'price' => 165000.00,
                'condition' => 'Excellent',
            ],
            [
                'title' => 'Sigma 35mm f/1.4 DG HSM Art',
                'category' => 'Lens',
                'description' => 'Legendary sharpness. Well maintained, no fungus or scratches.',
                'price' => 55000.00,
                'condition' => 'Excellent',
            ],
            [
                'title' => 'Profoto A1X AirTTL Sony',
                'category' => 'Flash',
                'description' => 'The world\'s smallest studio light. Round head for natural light.',
                'price' => 75000.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Impact C-Stand with Turtle Base',
                'category' => 'Stand',
                'description' => 'Professional studio stand. Extremely heavy duty and reliable.',
                'price' => 15000.00,
                'condition' => 'New',
            ],
            [
                'title' => 'Sony A7R V High Res Beast',
                'category' => 'Camera',
                'description' => '61MP full-frame sensor. 8-stop image stabilization. 1 year old.',
                'price' => 310000.00,
                'condition' => 'Mint',
            ],
            [
                'title' => 'Tamron 70-180mm f/2.8 (Sony E)',
                'category' => 'Lens',
                'description' => 'Lightweight and fast telephoto zoom. Perfect for wedding coverage.',
                'price' => 95000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'Godox V860III TTL Flash',
                'category' => 'Flash',
                'description' => 'Built-in modeling light and Li-ion battery. Versatile speedlight.',
                'price' => 14000.00,
                'condition' => 'Good',
            ],
            [
                'title' => 'Sirui Carbon Fiber Travel Tripod',
                'category' => 'Stand',
                'description' => 'Compact and lightweight for travel photographers. Includes ball head.',
                'price' => 18000.00,
                'condition' => 'Like New',
            ],
            [
                'title' => 'Fujifilm X-T5 Silver Edition',
                'category' => 'Camera',
                'description' => '40MP APS-C sensor. Beautiful vintage design. Includes 18-55mm lens.',
                'price' => 145000.00,
                'condition' => 'New',
            ],
            [
                'title' => 'Sony FE 85mm f/1.8 Prime',
                'category' => 'Lens',
                'description' => 'Incredible bokeh for the price. Fast AF. Used very rarely.',
                'price' => 42000.00,
                'condition' => 'Mint',
            ],
        ];

        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($districts as $index => $district) {
            $item_data = $items[$index];
            $user = $users->random();

            $item = MarketplaceItem::create([
                'user_id' => $user->id,
                'type' => 'sell',
                'title' => $item_data['title'],
                'category' => $item_data['category'],
                'description' => $item_data['description'],
                'price' => $item_data['price'],
                'condition' => $item_data['condition'],
                'location' => $district,
                'contact_number' => '6' . rand(000000000, 999999999),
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
                
                $imageName = $categoryImages[$item_data['category']] ?? 'camera.png';
                $imagePath = public_path("images/dummy/{$imageName}");
                
                if (file_exists($imagePath)) {
                    $item->addMedia($imagePath)
                         ->preservingOriginal()
                         ->toMediaCollection('marketplace_images');
                } else {
                    $item->addMediaFromUrl("https://loremflickr.com/800/600/photography,gear")
                         ->toMediaCollection('marketplace_images');
                }
            } catch (\Exception $e) {
                \Log::warning("Failed to add media to sell item: " . $e->getMessage());
            }
        }
    }
}
