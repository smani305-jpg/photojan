<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            'Alappuzha', 'Ernakulam', 'Idukki', 'Kannur', 'Kasaragod', 
            'Kollam', 'Kottayam', 'Kozhikode', 'Malappuram', 'Palakkad', 
            'Pathanamthitta', 'Thiruvananthapuram', 'Thrissur', 'Wayanad'
        ];

        foreach ($districts as $district) {
            \App\Models\District::updateOrCreate(['name' => $district]);
        }
    }
}
