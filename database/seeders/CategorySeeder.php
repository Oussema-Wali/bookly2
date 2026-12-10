<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Healthcare',
            'Restaurants',
            'Beauty & Wellness',
            'Sports & Fitness',
            'Automotive',
            'Education',
            'Technology',
            'Professional Services',
            'Entertainment',
            'Other',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate([
                'name' => $name,
            ]);
        }
    }
}