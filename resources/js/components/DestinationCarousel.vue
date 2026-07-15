<template>
    <div class="carousel-shell">
        <button class="carousel-btn left" @click="scrollLeft">‹</button>

        <div
            ref="carousel"
            class="d-flex overflow-auto gap-4 py-3 carousel-scroll"
            @mousedown="startDrag"
            @mousemove="onDrag"
            @mouseup="stopDrag"
            @mouseleave="stopDrag"
        >
            <a
                v-for="destination in destinations"
                :key="destination.id"
                :href="`/destinations/${destination.slug}`"
                class="destination-card"
            >
                <img class="hero-image" :src="getResponsiveSrc(destination.hero_image, 1600)"
                    :srcset="getSrcSet(destination.hero_image)" sizes="100vw" :alt="destination.title"
                    decoding="async">

                <div class="destination-hover-layer">
                    <span class="destination-type">{{ destination.type }}</span>

                    <h3>{{ destination.title }}</h3>
                    <p>{{ destination.country }}</p>

                    <div class="destination-hover-meta">
                        <span>€{{ Number(destination.price).toFixed(0) }}</span>

                        <span v-if="destination.discount_percent">
                            -{{ destination.discount_percent }}%
                        </span>
                    </div>

                    <small>
                        {{ formatDate(destination.available_from) }}
                        -
                        {{ formatDate(destination.available_until) }}
                    </small>

                    <strong class="mt-3">View details →</strong>
                </div>
            </a>
        </div>

        <button class="carousel-btn right" @click="scrollRight">›</button>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { getResponsiveSrc, getSrcSet } from '../helpers/imageHelpers'

const props = defineProps({
    initialDestinations: {
        type: Array,
        default: () => []
    }
})

const destinations = props.initialDestinations
const carousel = ref(null)

let isDragging = false
let startX = 0
let scrollStart = 0

const scrollLeft = () => {
    carousel.value.scrollBy({
        left: -420,
        behavior: 'smooth'
    })
}

const scrollRight = () => {
    carousel.value.scrollBy({
        left: 420,
        behavior: 'smooth'
    })
}

const startDrag = (event) => {
    isDragging = true
    startX = event.pageX - carousel.value.offsetLeft
    scrollStart = carousel.value.scrollLeft
}

const onDrag = (event) => {
    if (!isDragging) return

    event.preventDefault()

    const x = event.pageX - carousel.value.offsetLeft
    const walk = (x - startX) * 1.4

    carousel.value.scrollLeft = scrollStart - walk
}

const stopDrag = () => {
    isDragging = false
}

const formatDate = (dateValue) => {
    if (!dateValue) return 'Flexible'

    return new Date(dateValue).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short'
    })
}
</script>