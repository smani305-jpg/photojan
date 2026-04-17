<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class ExtraPostSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('role', 'photographer')->get();
        foreach ($users as $u) {
            Post::factory(15)->create(['user_id' => $u->id]);
        }
    }
}
