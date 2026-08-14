<?php

namespace Database\Seeders;

use App\Models\Destination;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Fiksni seeder za završni projekt.
         * Slugovi u ovom seederu namjerno su isti kao slugovi u DestinationImageSeederu,
         * jer se galerijske slike povezuju preko slug vrijednosti.
         */
        $templates = [
            'santorini-luxury-stay' => [
                'title' => 'Santorini Luxury Stay',
                'country' => 'Greece',
                'type' => 'Luxury',
                'price' => 2450,
                'days' => 7,
                'rating' => 4.9,
                'short_description' => 'Luxury stay on Santorini with sea views, traditional villages and relaxing island experiences.',
                'description' => 'This journey combines premium accommodation, coastal views, local gastronomy and carefully planned free time. It is designed for travellers who want a comfortable and visually impressive Mediterranean escape.',
            ],
            'dubai-premium-experience' => [
                'title' => 'Dubai Premium Experience',
                'country' => 'UAE',
                'type' => 'Luxury',
                'price' => 3200,
                'days' => 6,
                'rating' => 4.8,
                'short_description' => 'Premium Dubai experience with modern architecture, beaches, shopping and desert activities.',
                'description' => 'The itinerary connects Dubai’s skyline, luxury resorts, desert landscapes and urban attractions. It focuses on comfort, premium service and a dynamic city travel experience.',
            ],
            'thailand-island-hopping' => [
                'title' => 'Thailand Island Hopping',
                'country' => 'Thailand',
                'type' => 'Beach',
                'price' => 1850,
                'days' => 10,
                'rating' => 4.7,
                'short_description' => 'Explore Thailand through temples, tropical beaches, islands and coastal landscapes.',
                'description' => 'This trip is built around island hopping, cultural landmarks and relaxed beach days. It combines local experiences, nature and coastal destinations across Thailand.',
            ],
            'machu-picchu-trek' => [
                'title' => 'Machu Picchu Trek',
                'country' => 'Peru',
                'type' => 'Adventure',
                'price' => 2350,
                'days' => 9,
                'rating' => 4.8,
                'short_description' => 'Adventure journey through Peru with mountain landscapes and the historic Machu Picchu site.',
                'description' => 'The itinerary is focused on active travel, Andean landscapes and cultural heritage. It includes scenic routes, historic locations and time to explore one of the most recognizable sites in South America.',
            ],
            'norway-fjord-explorer' => [
                'title' => 'Norway Fjord Explorer',
                'country' => 'Norway',
                'type' => 'Nature',
                'price' => 2700,
                'days' => 8,
                'rating' => 4.7,
                'short_description' => 'Nature-focused journey through Norwegian fjords, coastal towns and northern landscapes.',
                'description' => 'This trip highlights fjords, mountains, coastal scenery and calm northern destinations. It is suited for travellers interested in dramatic landscapes and slower nature-based travel.',
            ],
            'croatian-island-cruise' => [
                'title' => 'Croatian Island Cruise',
                'country' => 'Croatia',
                'type' => 'Beach',
                'price' => 1600,
                'days' => 7,
                'rating' => 4.6,
                'short_description' => 'Island cruise along the Croatian coast with historic towns, beaches and Adriatic scenery.',
                'description' => 'The journey combines Croatian coastal towns, island landscapes and time near the sea. It is designed around relaxed movement between destinations and visually attractive Adriatic locations.',
            ],
            'prague-discovery' => [
                'title' => 'Prague Discovery',
                'country' => 'Czech Republic',
                'type' => 'City',
                'price' => 1200,
                'days' => 5,
                'rating' => 4.5,
                'short_description' => 'City break in Prague with historic architecture, viewpoints and cultural landmarks.',
                'description' => 'This city-focused itinerary explores Prague’s historic core, architectural details and atmospheric streets. It is suitable for travellers who prefer culture, walking routes and urban discovery.',
            ],
            'cape-town-explorer' => [
                'title' => 'Cape Town Explorer',
                'country' => 'South Africa',
                'type' => 'Adventure',
                'price' => 2600,
                'days' => 8,
                'rating' => 4.7,
                'short_description' => 'Explore Cape Town through coastal views, city landmarks and adventure activities.',
                'description' => 'The trip combines city discovery, coastal landscapes and recognizable natural viewpoints around Cape Town. It balances urban experiences with outdoor exploration.',
            ],
            'new-york-city-lights' => [
                'title' => 'New York City Lights',
                'country' => 'USA',
                'type' => 'City',
                'price' => 2100,
                'days' => 6,
                'rating' => 4.6,
                'short_description' => 'Urban travel experience in New York with skyline views, landmarks and city energy.',
                'description' => 'This itinerary focuses on New York’s iconic city atmosphere, viewpoints and recognizable landmarks. It is designed for travellers who want a fast-paced urban travel experience.',
            ],
            'iceland-northern-lights' => [
                'title' => 'Iceland Northern Lights',
                'country' => 'Iceland',
                'type' => 'Nature',
                'price' => 2850,
                'days' => 7,
                'rating' => 4.9,
                'short_description' => 'Nature trip through Iceland with waterfalls, volcanic landscapes and northern lights scenery.',
                'description' => 'The itinerary highlights Iceland’s dramatic natural environment, open landscapes and memorable viewpoints. It is intended for travellers interested in nature, photography and unique northern scenery.',
            ],
            'maldives-ocean-retreat' => [
                'title' => 'Maldives Ocean Retreat',
                'country' => 'Maldives',
                'type' => 'Beach',
                'price' => 3600,
                'days' => 7,
                'rating' => 4.9,
                'short_description' => 'Ocean retreat in the Maldives with tropical beaches, lagoons and relaxing resort stays.',
                'description' => 'This journey is centered on relaxation, tropical scenery and premium beach accommodation. It is ideal for travellers looking for a quiet ocean-focused escape.',
            ],
            'swiss-alps-adventure' => [
                'title' => 'Swiss Alps Adventure',
                'country' => 'Switzerland',
                'type' => 'Adventure',
                'price' => 2950,
                'days' => 8,
                'rating' => 4.8,
                'short_description' => 'Alpine adventure through Switzerland with lakes, mountain scenery and outdoor activities.',
                'description' => 'The trip combines Swiss mountain landscapes, scenic routes and outdoor travel moments. It is designed for travellers who enjoy nature, fresh air and active exploration.',
            ],
            'bali-paradise-escape' => [
                'title' => 'Bali Paradise Escape',
                'country' => 'Indonesia',
                'type' => 'Beach',
                'price' => 1750,
                'days' => 8,
                'rating' => 4.7,
                'short_description' => 'Bali escape with tropical resorts, rice terraces, temples and relaxed island experiences.',
                'description' => 'This itinerary connects beaches, cultural locations and lush landscapes across Bali. It balances relaxation with local discovery and nature-focused stops.',
            ],
            'paris-romantic-weekend' => [
                'title' => 'Paris Romantic Weekend',
                'country' => 'France',
                'type' => 'City',
                'price' => 1450,
                'days' => 4,
                'rating' => 4.6,
                'short_description' => 'Romantic city weekend in Paris with landmarks, river views and cultural experiences.',
                'description' => 'The itinerary is designed as a compact Paris city break with recognizable landmarks, walking routes and atmospheric urban views. It is suited for a shorter cultural trip.',
            ],
            'australian-coastal-escape' => [
                'title' => 'Australian Coastal Escape',
                'country' => 'Australia',
                'type' => 'Beach',
                'price' => 3100,
                'days' => 10,
                'rating' => 4.7,
                'short_description' => 'Australian coastal route with beaches, city views and natural landmarks.',
                'description' => 'This journey combines Australian coastal landscapes, well-known viewpoints and city surroundings. It is planned for travellers who want a mix of beaches, scenery and exploration.',
            ],
            'canadian-rockies' => [
                'title' => 'Canadian Rockies',
                'country' => 'Canada',
                'type' => 'Nature',
                'price' => 2900,
                'days' => 9,
                'rating' => 4.8,
                'short_description' => 'Nature journey through the Canadian Rockies with lakes, mountains and scenic routes.',
                'description' => 'The itinerary focuses on mountain landscapes, national park scenery and clear alpine lakes. It is suitable for travellers interested in nature and photography.',
            ],
            'tokyo-urban-discovery' => [
                'title' => 'Tokyo Urban Discovery',
                'country' => 'Japan',
                'type' => 'City',
                'price' => 2400,
                'days' => 7,
                'rating' => 4.7,
                'short_description' => 'Urban discovery of Tokyo with city lights, culture, temples and modern districts.',
                'description' => 'This trip explores Tokyo’s contrast of modern city life and traditional cultural locations. It is designed for travellers who enjoy technology, food, culture and dense urban energy.',
            ],
        ];

        $trips = [
            ['slug' => 'santorini-luxury-stay-243', 'hero_image' => 'images/destinations/santorini/oia-village-santorini-greece-view-of-traditiona-2026-03-24-10-14-04-utc.jpg'],
            ['slug' => 'dubai-premium-experience-525', 'hero_image' => 'images/destinations/dubai/51667-burj-al-arab-hotel-and-madinat-jumeirah-reso-2026-03-25-00-59-40-utc.jpg'],
            ['slug' => 'thailand-island-hopping-19', 'hero_image' => 'images/destinations/thailand/ayutthaya-thailand-at-wat-chaiwatthanaram-2026-03-24-11-25-14-utc.jpg'],
            ['slug' => 'machu-picchu-trek-645', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'norway-fjord-explorer-264', 'hero_image' => 'images/destinations/norway/the-fishing-village-of-reine-lofoten-norway-2026-01-09-11-34-48-utc.jpg'],
            ['slug' => 'croatian-island-cruise-630', 'hero_image' => 'images/destinations/croatia/stunning-aerial-view-of-rovinj-croatia-at-sunset-2026-01-07-05-59-41-utc.jpg'],
            ['slug' => 'santorini-luxury-stay-952', 'hero_image' => 'images/destinations/santorini/oia-village-santorini-greece-view-of-traditiona-2026-03-24-10-14-04-utc.jpg'],
            ['slug' => 'machu-picchu-trek-408', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'prague-discovery-130', 'hero_image' => 'images/destinations/czech/the-view-over-prague-rooftops-2026-03-09-23-11-49-utc.jpg'],
            ['slug' => 'cape-town-explorer-729', 'hero_image' => 'images/destinations/south_africa/aerial-view-of-a-waterfront-cape-town-cityscape-wi-2026-03-18-06-36-25-utc.jpg'],
            ['slug' => 'new-york-city-lights-621', 'hero_image' => 'images/destinations/new_york/new-york-views-2026-03-17-00-26-23-utc.jpeg'],
            ['slug' => 'cape-town-explorer-668', 'hero_image' => 'images/destinations/south_africa/aerial-view-of-a-waterfront-cape-town-cityscape-wi-2026-03-18-06-36-25-utc.jpg'],
            ['slug' => 'iceland-northern-lights-314', 'hero_image' => 'images/destinations/iceland/aurora-nothern-lights-in-lofoten-islands-norway-2026-03-16-00-37-00-utc.jpg'],
            ['slug' => 'thailand-island-hopping-642', 'hero_image' => 'images/destinations/thailand/ayutthaya-thailand-at-wat-chaiwatthanaram-2026-03-24-11-25-14-utc.jpg'],
            ['slug' => 'maldives-ocean-retreat-454', 'hero_image' => 'images/destinations/maldives/couple-in-white-on-a-tropical-beach-jetty-2026-03-09-08-13-45-utc.jpg'],
            ['slug' => 'machu-picchu-trek-744', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'swiss-alps-adventure-376', 'hero_image' => 'images/destinations/switzerland/aerial-view-of-lake-of-the-four-cantons-morschach-2026-03-13-01-59-07-utc.jpg'],
            ['slug' => 'bali-paradise-escape-146', 'hero_image' => 'images/destinations/bali/tropical-poolside-resort-with-palms-and-loungers-2026-03-16-00-38-20-utc.jpg'],
            ['slug' => 'machu-picchu-trek-124', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'iceland-northern-lights-162', 'hero_image' => 'images/destinations/iceland/aurora-nothern-lights-in-lofoten-islands-norway-2026-03-16-00-37-00-utc.jpg'],
            ['slug' => 'dubai-premium-experience-128', 'hero_image' => 'images/destinations/dubai/51667-burj-al-arab-hotel-and-madinat-jumeirah-reso-2026-03-25-00-59-40-utc.jpg'],
            ['slug' => 'swiss-alps-adventure-658', 'hero_image' => 'images/destinations/switzerland/aerial-view-of-lake-of-the-four-cantons-morschach-2026-03-13-01-59-07-utc.jpg'],
            ['slug' => 'bali-paradise-escape-492', 'hero_image' => 'images/destinations/bali/tropical-poolside-resort-with-palms-and-loungers-2026-03-16-00-38-20-utc.jpg'],
            ['slug' => 'paris-romantic-weekend-744', 'hero_image' => 'images/destinations/paris/seine-in-paris-with-eiffel-tower-in-autumn-time-2026-04-13-23-13-15-utc.jpg'],
            ['slug' => 'swiss-alps-adventure-862', 'hero_image' => 'images/destinations/switzerland/aerial-view-of-lake-of-the-four-cantons-morschach-2026-03-13-01-59-07-utc.jpg'],
            ['slug' => 'santorini-luxury-stay-644', 'hero_image' => 'images/destinations/santorini/oia-village-santorini-greece-view-of-traditiona-2026-03-24-10-14-04-utc.jpg'],
            ['slug' => 'machu-picchu-trek-462', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'prague-discovery-240', 'hero_image' => 'images/destinations/czech/the-view-over-prague-rooftops-2026-03-09-23-11-49-utc.jpg'],
            ['slug' => 'australian-coastal-escape-722', 'hero_image' => 'images/destinations/australia/sydney-opera-house-at-sunset-2026-03-18-10-58-02-utc.jpg'],
            ['slug' => 'thailand-island-hopping-399', 'hero_image' => 'images/destinations/thailand/ayutthaya-thailand-at-wat-chaiwatthanaram-2026-03-24-11-25-14-utc.jpg'],
            ['slug' => 'new-york-city-lights-62', 'hero_image' => 'images/destinations/new_york/new-york-views-2026-03-17-00-26-23-utc.jpg'],
            ['slug' => 'machu-picchu-trek-474', 'hero_image' => 'images/destinations/machu_picchu/breathtaking-landscape-of-ancient-majestic-machupi-2026-03-20-00-59-09-utc.jpg'],
            ['slug' => 'canadian-rockies-486', 'hero_image' => 'images/destinations/canada/mt-robson-2026-03-16-06-06-51-utc.jpg'],
            ['slug' => 'santorini-luxury-stay-37', 'hero_image' => 'images/destinations/santorini/oia-village-santorini-greece-view-of-traditiona-2026-03-24-10-14-04-utc.jpg'],
            ['slug' => 'tokyo-urban-discovery-877', 'hero_image' => 'images/destinations/japan/tokyo-tower-and-cityscape-at-night-with-beautiful-2026-03-19-23-37-59-utc.jpg'],
            ['slug' => 'dubai-premium-experience-49', 'hero_image' => 'images/destinations/dubai/51667-burj-al-arab-hotel-and-madinat-jumeirah-reso-2026-03-25-00-59-40-utc.jpg'],
            ['slug' => 'thailand-island-hopping-671', 'hero_image' => 'images/destinations/thailand/ayutthaya-thailand-at-wat-chaiwatthanaram-2026-03-24-11-25-14-utc.jpg'],
            ['slug' => 'maldives-ocean-retreat-9', 'hero_image' => 'images/destinations/maldives/couple-in-white-on-a-tropical-beach-jetty-2026-03-09-08-13-45-utc.jpg'],
            ['slug' => 'thailand-island-hopping-7', 'hero_image' => 'images/destinations/thailand/ayutthaya-thailand-at-wat-chaiwatthanaram-2026-03-24-11-25-14-utc.jpg'],
            ['slug' => 'canadian-rockies-889', 'hero_image' => 'images/destinations/canada/mt-robson-2026-03-16-06-06-51-utc.jpg'],
        ];

        $columns = Schema::getColumnListing('destinations');

        foreach ($trips as $index => $trip) {
            $baseKey = $this->baseKeyFromSlug($trip['slug']);
            $number = $this->numberFromSlug($trip['slug']);
            $template = $templates[$baseKey];

            $heroImage = $this->cleanImagePath($trip['hero_image']);

            $data = [
                'title' => $template['title'] . ' ' . $number,
                'slug' => $trip['slug'],
                'country' => $template['country'],
                'type' => $template['type'],
                'price' => $template['price'] + (($index % 4) * 120),
                'days' => $template['days'],
                'rating' => min(5.0, $template['rating'] + (($index % 3) * 0.1)),
                'hero_image' => $heroImage,
                'short_description' => $template['short_description'],
                'description' => $template['description'],
                'featured' => $index < 8,
                'discount_percent' => $index % 5 === 0 ? 15 : null,
                'available_from' => Carbon::create(2026, 9, 1)->addDays($index * 2)->toDateString(),
                'available_until' => Carbon::create(2027, 4, 1)->addDays($index * 2)->toDateString(),
            ];

            if (in_array('optimized_hero_image', $columns, true)) {
                $data['optimized_hero_image'] = $this->optimizedImagePath($heroImage);
            }

            $data = array_intersect_key($data, array_flip($columns));

            $destination = Destination::query()->firstOrNew([
                'slug' => $trip['slug'],
            ]);

            $destination->forceFill($data)->save();
        }

        $this->command?->info('Seeded fixed destinations: ' . count($trips));
    }

    private function baseKeyFromSlug(string $slug): string
    {
        return preg_replace('/-\d+$/', '', $slug) ?? $slug;
    }

    private function numberFromSlug(string $slug): string
    {
        return Str::afterLast($slug, '-');
    }

    private function cleanImagePath(string $path): string
    {
        $path = preg_replace('/[\x00-\x1F\x7F]+/u', '', $path) ?? $path;

        return ltrim(trim($path), '/');
    }

    private function optimizedImagePath(string $path): string
    {
        return preg_replace('/\.(jpg|jpeg|png|webp)$/i', '-1600.webp', $path) ?? $path;
    }
}
