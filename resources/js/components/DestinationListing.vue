<template>
    <section class="destinations-page">
        <div class="container">

            <div class="filters-panel">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-4">
                        <label>Search destination</label>
                        <input
                            v-model="search"
                            type="text"
                            class="form-control"
                            placeholder="Search Bali, Paris, Iceland..."
                        >
                    </div>

                    <div class="col-lg-3">
                        <label>Travel type</label>
                        <select v-model="selectedType" class="form-select">
                            <option value="">All types</option>
                            <option value="Beach">Beach</option>
                            <option value="City">City</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Luxury">Luxury</option>
                            <option value="Nature">Nature</option>
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <label>Sort by</label>
                        <select v-model="sortBy" class="form-select">
                            <option value="popular">Most popular</option>
                            <option value="price-low">Price: low to high</option>
                            <option value="price-high">Price: high to low</option>
                            <option value="duration">Duration</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <button class="btn btn-warning w-100" @click="resetFilters">
                            Reset
                        </button>
                    </div>

                </div>
            </div>

            <div class="results-info">
                Showing {{ visibleDestinations.length }} of {{ filteredDestinations.length }} destinations
            </div>

            <div class="row g-4">
                <div
                    v-for="destination in visibleDestinations"
                    :key="destination.id"
                    class="col-md-6 col-xl-4"
                >
                    <div class="destination-list-card">

                        <div class="destination-image-wrapper">
                        <img class="hero-image" :src="getResponsiveSrc(destination.hero_image, 1600)"
                            :srcset="getSrcSet(destination.hero_image)" sizes="100vw" :alt="destination.title"
                            decoding="async">

                            <span class="destination-badge">
                                {{ destination.type }}
                            </span>
                        </div>

                        <div class="destination-card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h3>{{ destination.title }}</h3>
                                    <p>{{ destination.country }}</p>
                                </div>

                                <span class="rating">
                                    ★ {{ destination.rating }}
                                </span>
                            </div>

                            <p class="destination-description">
                                {{ destination.short_description }}
                            </p>

                            <div class="destination-meta">
                                <span>{{ destination.days }} days</span>
                                <span>From €{{ destination.price }}</span>
                            </div>

                            <a :href="`/destinations/${destination.slug}`" class="btn btn-outline-warning w-100 mt-3">
                                View details
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="text-center mt-5" v-if="visibleCount < filteredDestinations.length">
                <button class="btn btn-warning rounded-pill px-5 py-3" @click="loadMore">
                    Load more destinations
                </button>
            </div>

        </div>
    </section>
</template>

<script setup>
import { ref, computed } from 'vue'
import { getResponsiveSrc, getSrcSet } from '../helpers/imageHelpers'

const props = defineProps({
    initialDestinations: {
        type: Array,
        default: () => []
    }
})

const search = ref('')
const selectedType = ref('')
const sortBy = ref('popular')
const visibleCount = ref(9)

const destinations = props.initialDestinations

const destinations_static = [
    {
        id: 1,
        title: 'Bali Paradise Escape',
        country: 'Indonesia',
        type: 'Beach',
        price: 1890,
        days: 8,
        rating: 4.9,
        image: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4',
        description: 'Tropical beaches, private villas and unforgettable sunsets.'
    },
    {
        id: 2,
        title: 'Santorini Luxury Stay',
        country: 'Greece',
        type: 'Luxury',
        price: 2490,
        days: 6,
        rating: 4.8,
        image: 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff',
        description: 'White villages, blue domes and premium Mediterranean views.'
    },
    {
        id: 3,
        title: 'Tokyo Urban Discovery',
        country: 'Japan',
        type: 'City',
        price: 2190,
        days: 7,
        rating: 4.7,
        image: 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf',
        description: 'A vibrant mix of modern culture, food and tradition.'
    },
    {
        id: 4,
        title: 'Iceland Northern Lights',
        country: 'Iceland',
        type: 'Nature',
        price: 2790,
        days: 9,
        rating: 4.9,
        image: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
        description: 'Glaciers, waterfalls and magical northern lights.'
    },
    {
        id: 5,
        title: 'Swiss Alps Adventure',
        country: 'Switzerland',
        type: 'Adventure',
        price: 3190,
        days: 7,
        rating: 4.8,
        image: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
        description: 'Mountain escapes, scenic trains and alpine landscapes.'
    },
    {
        id: 6,
        title: 'Dubai Premium Experience',
        country: 'United Arab Emirates',
        type: 'Luxury',
        price: 3990,
        days: 5,
        rating: 4.6,
        image: 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c',
        description: 'Modern architecture, desert tours and luxury resorts.'
    },
    {
        id: 7,
        title: 'Maldives Ocean Retreat',
        country: 'Maldives',
        type: 'Beach',
        price: 4290,
        days: 10,
        rating: 5.0,
        image: 'https://images.unsplash.com/photo-1573843981267-be1999ff37cd',
        description: 'Crystal clear water, overwater villas and pure relaxation.'
    },
    {
        id: 8,
        title: 'Paris Romantic Weekend',
        country: 'France',
        type: 'City',
        price: 1390,
        days: 4,
        rating: 4.5,
        image: 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34',
        description: 'Romantic streets, fine dining and iconic landmarks.'
    },
    {
        id: 9,
        title: 'Morocco Desert Journey',
        country: 'Morocco',
        type: 'Adventure',
        price: 1690,
        days: 6,
        rating: 4.6,
        image: 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429',
        description: 'Sahara dunes, camel rides and traditional riads.'
    },
    {
        id: 10,
        title: 'Thailand Island Hopping',
        country: 'Thailand',
        type: 'Beach',
        price: 1790,
        days: 9,
        rating: 4.7,
        image: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
        description: 'Tropical islands, turquoise sea and vibrant nightlife.'
    },
    {
        id: 11,
        title: 'Norway Fjord Explorer',
        country: 'Norway',
        type: 'Nature',
        price: 2890,
        days: 8,
        rating: 4.8,
        image: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b',
        description: 'Dramatic fjords, scenic cruises and Nordic landscapes.'
    },
    {
        id: 12,
        title: 'New York City Lights',
        country: 'United States',
        type: 'City',
        price: 2390,
        days: 6,
        rating: 4.4,
        image: 'https://images.unsplash.com/photo-1485871981521-5b1fd3805eee',
        description: 'Skyscrapers, museums, Broadway and endless city energy.'
    }
]

const filteredDestinations = computed(() => {
    let results = destinations.filter(destination => {
        const matchesSearch =
            destination.title.toLowerCase().includes(search.value.toLowerCase()) ||
            destination.country.toLowerCase().includes(search.value.toLowerCase())

        const matchesType =
            selectedType.value === '' || destination.type === selectedType.value

        return matchesSearch && matchesType
    })

    if (sortBy.value === 'price-low') {
        results = [...results].sort((a, b) => a.price - b.price)
    }

    if (sortBy.value === 'price-high') {
        results = [...results].sort((a, b) => b.price - a.price)
    }

    if (sortBy.value === 'duration') {
        results = [...results].sort((a, b) => a.days - b.days)
    }

    if (sortBy.value === 'popular') {
        results = [...results].sort((a, b) => b.rating - a.rating)
    }

    return results
})

const visibleDestinations = computed(() => {
    return filteredDestinations.value.slice(0, visibleCount.value)
})

const loadMore = () => {
    visibleCount.value += 6
}

const resetFilters = () => {
    search.value = ''
    selectedType.value = ''
    sortBy.value = 'popular'
    visibleCount.value = 9
}
</script>