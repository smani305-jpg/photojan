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
            // Determine theme: exclusively Indian wedding images as requested
            $theme = 'indian-wedding,bridal,traditional';
            $categories = ['Wedding', 'Wildlife/Nature', 'Fashion/Portrait', 'Maternity/Baby', 'Product/Commercial', 'Travel/Event'];
            $post->category = $categories[array_rand($categories)];
            $post->save();
            
            /* 
            // Commented out slow image downloads for faster seeding
            $imageCount = rand(3, 5);
            for ($i = 0; $i < $imageCount; $i++) {
                $width = 1080 + $i;
                $height = 1080 + $i;
                $url = "https://loremflickr.com/{$width}/{$height}/{$theme}?random=" . ($post->id * 10 + $i);
                try {
                    $post->addMediaFromUrl($url)->toMediaCollection('posts');
                } catch (\Exception $e) {}
            }
            */
        });
    }



}
