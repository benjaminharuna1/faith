<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Inspirational stage presentation at community event', 'category' => 'events', 'image' => '/images/gallery-01.jpg', 'featured' => true],
            ['title' => 'Children in classroom learning session', 'category' => 'education', 'image' => '/images/gallery-02.jpg', 'featured' => false],
            ['title' => 'Volunteers preparing care packages for distribution', 'category' => 'events', 'image' => '/images/gallery-03.jpg', 'featured' => false],
            ['title' => 'Children in prayer and worship', 'category' => 'activities', 'image' => '/images/gallery-04.jpg', 'featured' => false],
            ['title' => 'Interactive teaching session with children', 'category' => 'education', 'image' => '/images/gallery-05.jpg', 'featured' => true],
            ['title' => 'Kids enjoying the ball pit at play event', 'category' => 'activities', 'image' => '/images/gallery-06.jpg', 'featured' => false],
            ['title' => 'Community food distribution with children', 'category' => 'events', 'image' => '/images/gallery-07.jpg', 'featured' => false],
            ['title' => 'Children playing in colorful ball pit', 'category' => 'activities', 'image' => '/images/gallery-08.jpg', 'featured' => false],
            ['title' => 'Child rights sensitization advocacy event', 'category' => 'events', 'image' => '/images/gallery-09.jpg', 'featured' => false],
            ['title' => 'Faith & Fun volunteer team', 'category' => 'events', 'image' => '/images/gallery-10.jpg', 'featured' => false],
            ['title' => 'Large community celebration event', 'category' => 'events', 'image' => '/images/gallery-11.jpg', 'featured' => false],
        ];

        foreach ($items as $index => $item) {
            GalleryItem::query()->updateOrCreate(
                ['image' => $item['image']],
                array_merge($item, [
                    'alt' => $item['title'],
                    'sort_order' => $index + 1,
                    'is_visible' => true,
                ])
            );
        }
    }
}
