<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'icon' => 'chef-hat',
                'title' => 'Professional Chefs',
                'description' => 'Our experienced chefs prepare every meal with passion and premium ingredients.',
            ],
            [
                'icon' => 'leaf',
                'title' => 'Fresh Ingredients',
                'description' => 'We use only fresh and carefully selected ingredients every single day.',
            ],
            [
                'icon' => 'clock-3',
                'title' => 'Fast Service',
                'description' => 'Enjoy quick and friendly service without compromising food quality.',
            ],
            [
                'icon' => 'star',
                'title' => 'Top Rated',
                'description' => 'Thousands of satisfied customers recommend our restaurant for its quality and hospitality.',
            ],
            [
                'icon' => 'utensils-crossed',
                'title' => 'Delicious Menu',
                'description' => 'Explore a wide selection of delicious dishes, desserts, and refreshing beverages.',
            ],
            [
                'icon' => 'calendar-check-2',
                'title' => 'Easy Reservation',
                'description' => 'Book your table online in just a few clicks and enjoy a seamless dining experience.',
            ],
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }
    }
}
