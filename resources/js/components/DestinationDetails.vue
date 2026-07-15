<template>
    <main class="details-page">

        <section class="details-hero">
            <img class="hero-image" :src="getResponsiveSrc(destination.hero_image, 1600)"
                :srcset="getSrcSet(destination.hero_image)" sizes="100vw" :alt="destination.title"
                decoding="async">

            <div class="details-hero-overlay"></div>

            <div class="container details-hero-content">
                <span class="details-badge">{{ destination.country }}</span>

                <h1>{{ destination.title }}</h1>

                <p>{{ destination.short_description }}</p>
            </div>
        </section>

        <section class="details-content">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-8">

                        <section class="details-section">
                            <h2>About this trip</h2>
                            <p>{{ destination.description }}</p>
                        </section>

                        <section class="details-section">
                            <h2>Gallery</h2>

                            <div class="details-gallery">
                               <img v-for="image in destination.images" :key="image.id" :src="image.image_url"
                                    alt="Travel gallery image" loading="lazy" decoding="async">
                            </div>
                        </section>

                        <section class="details-section">
                            <h2>Trip highlights</h2>

                            <div class="highlight-grid">
                                <div
                                    v-for="highlight in highlights"
                                    :key="highlight"
                                    class="highlight-card"
                                >
                                    {{ highlight }}
                                </div>
                            </div>
                        </section>

                        <section class="details-section">
                            <h2>Itinerary</h2>

                            <div class="itinerary-list">
                                <div
                                    v-for="day in itinerary"
                                    :key="day.day"
                                    class="itinerary-item"
                                >
                                    <span>Day {{ day.day }}</span>
                                    <div>
                                        <h4>{{ day.title }}</h4>
                                        <p>{{ day.description }}</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="details-section">
                            <h2>Traveler reviews</h2>

                            <div class="review-list">
                               <div v-for="review in destination.reviews" :key="review.id" class="review-card">
                                    <strong>{{ review.reviewer_name }}</strong>
                                    <span>★ {{ review.rating }}</span>
                                    <p>{{ review.comment }}</p>
                                </div>
                            </div>
                        </section>

                    </div>

                    <div class="col-lg-4">
                        <aside class="booking-card">
                            <span class="price">€{{ destination.price }}</span>
                            <p>per person</p>

                            <div class="booking-info">
                                <div>
                                    <strong>{{ destination.days }}</strong>
                                    <span>days</span>
                                </div>

                                <div>
                                    <strong>{{ destination.rating }}</strong>
                                    <span>rating</span>
                                </div>
                            </div>
                            <a :href="`/booking/${destination.slug}`"
                                class="btn btn-warning w-100 rounded-pill py-3 mt-4">
                                Book this trip
                            </a>

                            <button class="btn btn-outline-light w-100 rounded-pill py-3 mt-3">
                                Ask for details
                            </button>
                        </aside>
                    </div>

                </div>
            </div>
        </section>

    </main>
</template>

<script setup>
import { getResponsiveSrc, getSrcSet } from '../helpers/imageHelpers'

const props = defineProps({
    initialDestination: {
        type: Object,
        required: true
    }
});

const destination = props.initialDestination;

const highlights = [
    'Private accommodation',
    'Guided cultural tours',
    'Luxury travel experience',
    'Airport transfer',
    'Local food tasting',
    'Curated activities'
]

const itinerary = [
    {
        day: 1,
        title: 'Arrival',
        description: 'Private transfer and hotel check-in.'
    },
    {
        day: 2,
        title: 'Local experience',
        description: 'Guided tour and cultural activities.'
    },
    {
        day: 3,
        title: 'Relaxation',
        description: 'Free time, premium accommodation and optional extras.'
    },
    {
        day: 4,
        title: 'Departure',
        description: 'Breakfast and transfer to the airport.'
    }
]

const destination_static = {
    title: 'Bali Paradise Escape',
    country: 'Indonesia',
    price: 1890,
    days: 8,
    rating: 4.9,
    heroImage: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4',
    shortDescription: 'Tropical beaches, private villas and unforgettable sunsets.',
    description:
        'Experience Bali through a premium travel package combining luxury accommodation, tropical landscapes, cultural experiences and curated activities. This page is intentionally rich with images and dynamic content, making it useful for performance testing.',
    gallery: [
        'https://images.unsplash.com/photo-1537996194471-e657df975ab4',
        'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2',
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
        'https://images.unsplash.com/photo-1573843981267-be1999ff37cd',
        'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2',
        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee'
    ],
    highlights: [
        'Private villa accommodation',
        'Guided cultural tours',
        'Luxury beach experience',
        'Sunset dinner',
        'Airport transfer',
        'Local food tasting'
    ],
    itinerary: [
        {
            day: 1,
            title: 'Arrival in Bali',
            description: 'Private transfer to your luxury villa and welcome dinner.'
        },
        {
            day: 2,
            title: 'Beach relaxation',
            description: 'A full day at premium beach clubs and tropical beaches.'
        },
        {
            day: 3,
            title: 'Cultural discovery',
            description: 'Visit temples, local markets and traditional villages.'
        },
        {
            day: 4,
            title: 'Island adventure',
            description: 'Boat trip, snorkeling and sunset experience.'
        }
    ],
    reviews: [
        {
            name: 'Ana K.',
            rating: 5,
            comment: 'Amazing experience, everything was perfectly organized.'
        },
        {
            name: 'Marko P.',
            rating: 4.8,
            comment: 'Beautiful destination and excellent accommodation.'
        },
        {
            name: 'Ivana R.',
            rating: 4.9,
            comment: 'The trip felt luxurious and very well planned.'
        }
    ]
}
</script>