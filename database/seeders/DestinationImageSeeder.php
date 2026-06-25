<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\DestinationImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DestinationImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [

            'https://images.unsplash.com/photo-1537996194471-e657df975ab4',
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf',
            'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff',
            'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
            'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2',
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b',
            'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
        ];

        Destination::all()->each(function ($destination) use ($images) {

            for ($i = 1; $i <= rand(5, 8); $i++) {

                DestinationImage::create([
                    'destination_id' => $destination->id,
                    'image_url' => fake()->randomElement($images),
                    'sort_order' => $i
                ]);
            }
        });
    }
}
