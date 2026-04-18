<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'caption' => fake()->sentence(12),
            'location' => fake()->city() . ', ' . fake()->country(),
        ];
    }

    /**
     * Set the category theme for the post images.
     */
    public function theme(string $keyword): static
    {
        return $this->state(fn (array $attributes) => [
            'theme_keyword' => $keyword,
        ]);
    }

    public function configure()
    {
        return $this->afterCreating(function (\App\Models\Post $post) {
            // Determine theme: mainly wedding images as requested
            $theme = 'wedding';
            $categories = ['Wedding', 'Wildlife/Nature', 'Fashion/Portrait', 'Maternity/Baby', 'Product/Commercial', 'Travel/Event'];
            $post->category = $categories[array_rand($categories)];
            $post->save();
            
            // Add between 3 and 5 images per post to make it swippable
            $imageCount = rand(3, 5);
            
            for ($i = 0; $i < $imageCount; $i++) {
                // Using varied dimensions and random seed to ensure distinct images
                $width = 1080 + $i;
                $height = 1080 + $i;
                $url = "https://loremflickr.com/{$width}/{$height}/{$theme}?random=" . ($post->id * 10 + $i);
                
                try {
                    $post->addMediaFromUrl($url)
                        ->toMediaCollection('posts');
                } catch (\Exception $e) {
                    // Silently fail if network is down or service is unavailable
                }
            }
        });
    }



}
