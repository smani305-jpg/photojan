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
            // Determine theme: pick wedding or wildlife
            $theme = collect(['wedding', 'wildlife'])->random();
            
            $url = "https://loremflickr.com/1080/1080/{$theme}?lock=" . $post->id;
            
            try {
                $post->addMediaFromUrl($url)
                    ->toMediaCollection('posts');
            } catch (\Exception $e) {
                // Silently fail if network is down or service is unavailable
            }
        });
    }
}
