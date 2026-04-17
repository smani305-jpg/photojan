<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;

class EngagementSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $posts = Post::all();

        $comments = [
            'Beautiful shot!', 'Amazing lighting 😍', 'Wow, absolutely stunning.', 'Great composition.', 'Love the vibe of this photo.', 'Incredible!', 'So good🔥', 'Perfect moment captured.', 'Masterpiece.', 'Where was this taken?', 'I want to go there!', 'This is purely magical.'
        ];

        foreach ($posts as $post) {
            // Randomly assign 5-20 likes
            $likers = $users->random(rand(1, min(10, $users->count())));
            foreach($likers as $user) {
                Like::firstOrCreate([
                    'user_id' => $user->id,
                    'post_id' => $post->id
                ]);
            }

            // Randomly assign 2-8 comments
            $numComments = rand(2, 8);
            for ($i=0; $i<$numComments; $i++) {
                Comment::create([
                    'user_id' => $users->random()->id,
                    'post_id' => $post->id,
                    'body' => $comments[array_rand($comments)]
                ]);
            }
        }
    }
}
