<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Message;

class MessageSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        if ($users->count() < 2) return;

        $conversations = [
            ['content' => 'Hey, I love your wedding photography!', 'booking' => true],
            ['content' => 'Thank you so much! Are you looking for a shoot?', 'booking' => false],
            ['content' => 'Yes, I have an event on the 25th of next month.', 'booking' => true],
            ['content' => 'I am available on that day. Let me know the details.', 'booking' => false],
            ['content' => 'Awesome! Can you send me your pricing package?', 'booking' => false],
            ['content' => 'Sure thing, sending it over now.', 'booking' => false],
        ];

        // Create some conversations between random users
        for ($i = 0; $i < 5; $i++) {
            $sender = $users->random();
            $receiver = $users->where('id', '!=', $sender->id)->random();

            foreach ($conversations as $index => $msg) {
                Message::create([
                    'sender_id' => ($index % 2 == 0) ? $sender->id : $receiver->id,
                    'receiver_id' => ($index % 2 == 0) ? $receiver->id : $sender->id,
                    'content' => $msg['content'],
                    'booking_date' => $msg['booking'] ? now()->addDays(rand(10, 30)) : null,
                    'is_read' => $index < count($conversations) - 1, // Last message unread
                    'created_at' => now()->subHours(count($conversations) - $index),
                ]);
            }
        }
    }
}
