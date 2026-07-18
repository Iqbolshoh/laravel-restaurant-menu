<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80',
                'title' => 'Taste The Best Food',
                'description' => 'Fresh ingredients and unforgettable dining experience.',
                'button' => 'Explore Menu',
                'url' => '/menu',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80',
                'title' => 'Reserve Your Table',
                'description' => 'Book your table online in just a few clicks.',
                'button' => 'Book Now',
                'url' => '/reservation',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1600&q=80',
                'title' => 'Professional Chefs',
                'description' => 'Prepared with love by experienced chefs.',
                'button' => 'Contact Us',
                'url' => '/contact',
            ],
        ];

        foreach ($slides as $slide) {
            Slide::create($slide);
        }
    }
}
