<template>
    <div class="carousel-shell">
        <button class="carousel-btn left" @click="scrollLeft">‹</button>

        <div
            class="experience-wrapper"
            ref="wrapper"
            @mousedown="startDrag"
            @mousemove="onDrag"
            @mouseup="stopDrag"
            @mouseleave="stopDrag"
        >
            <a
                class="experience-card"
                v-for="destination in duplicatedDestinations"
                :key="`${destination.id}-${Math.random()}`"
                :href="`/destinations/${destination.slug}`"
            >
                <img :src="getResponsiveSrc(destination.hero_image, 1600)"
                    :srcset="getSrcSet(destination.hero_image)" 
                    sizes="100vw" :alt="destination.title" 
                    loading="lazy" 
                    decoding="async">

                <div class="experience-gradient"></div>

                <div class="experience-content">
                    <span>{{ destination.type }}</span>

                    <h2>{{ destination.title }}</h2>

                    <div class="experience-info">
                        <p>From €{{ discountedPrice(destination) }}</p>

                        <p>
                            {{ formatDate(destination.available_from) }}
                            -
                            {{ formatDate(destination.available_until) }}
                        </p>
                    </div>

                    <strong>Explore →</strong>
                </div>
            </a>
        </div>

        <button class="carousel-btn right" @click="scrollRight">›</button>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { getResponsiveSrc, getSrcSet } from '../helpers/imageHelpers'

const props = defineProps({
    initialDestinations: {
        type: Array,
        default: () => []
    }
})

const wrapper = ref(null)

const duplicatedDestinations = computed(() => [
    ...props.initialDestinations,
    ...props.initialDestinations
])

let isDragging = false
let startX = 0
let scrollStart = 0

const scrollLeft = () => {
    wrapper.value.scrollBy({
        left: -530,
        behavior: 'smooth'
    })
}

const scrollRight = () => {
    wrapper.value.scrollBy({
        left: 530,
        behavior: 'smooth'
    })
}

const startDrag = (event) => {
    isDragging = true
    startX = event.pageX - wrapper.value.offsetLeft
    scrollStart = wrapper.value.scrollLeft
}

const onDrag = (event) => {
    if (!isDragging) return

    event.preventDefault()

    const x = event.pageX - wrapper.value.offsetLeft
    const walk = (x - startX) * 1.4

    wrapper.value.scrollLeft = scrollStart - walk
}

const stopDrag = () => {
    isDragging = false
}

const discountedPrice = (destination) => {
    const price = Number(destination.price)

    if (!destination.discount_percent) {
        return price.toFixed(0)
    }

    return (price - price * destination.discount_percent / 100).toFixed(0)
}

const formatDate = (dateValue) => {
    if (!dateValue) return 'Flexible'

    return new Date(dateValue).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short'
    })
}

onMounted(() => {
    setInterval(() => {
        if (!wrapper.value || isDragging) return

        wrapper.value.scrollBy({
            left: 530,
            behavior: 'smooth'
        })

        const maxScroll = wrapper.value.scrollWidth / 2

        if (wrapper.value.scrollLeft >= maxScroll) {
            wrapper.value.scrollLeft = 0
        }
    }, 4500)
})
</script>