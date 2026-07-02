<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Laptops', 'dec' => 'Portable computers for work, study, and creative tasks.'],
            ['name' => 'Smartphones', 'dec' => 'Latest mobile devices with powerful cameras and performance.'],
            ['name' => 'Smart Watches', 'dec' => 'Wearable devices for health, fitness, and notifications.'],
            ['name' => 'Tablets', 'dec' => 'Flexible touch devices for entertainment and productivity.'],
            ['name' => 'Gaming Accessories', 'dec' => 'Controllers, mice, headsets, and other gaming gear.'],
            ['name' => 'Headphones', 'dec' => 'Wired and wireless audio accessories for music and calls.'],
            ['name' => 'Computer Accessories', 'dec' => 'Keyboards, mice, chargers, and useful desk essentials.'],
            ['name' => 'Storage Devices', 'dec' => 'Portable SSDs, flash drives, and high-capacity storage.'],
            ['name' => 'Monitors', 'dec' => 'High-resolution screens for workstations and gaming setups.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
