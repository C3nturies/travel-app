<template>
    <section
        ref="sectionRef"
        class="depth-section"
    >
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <span class="section-subtitle">TRAVEL WITH PURPOSE</span>

                    <h2 class="depth-title">
                        Feel closer to every destination
                    </h2>

                    <p class="depth-text">
                        We create journeys that feel personal, immersive and carefully designed —
                        from peaceful landscapes to unforgettable shared moments.
                    </p>

                    <a href="/destinations" class="btn btn-warning rounded-pill px-5 py-3">
                        Explore journeys
                    </a>
                </div>

                <div class="col-lg-6">
                    <div class="depth-visual">
                        <img
                            class="depth-bg"
                            :style="{ transform: `scale(${bgScale})` }"
                            src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
                            alt="Travel landscape"
                            loading="lazy"
                            decoding="async"
                        >

                        <img
                            class="depth-people"
                            :style="{ transform: `translateY(${peopleY}px) scale(${peopleScale})` }"
                            :src="'/images/misc/ChatGPT Image Jun 17, 2026, 08_00_59 PM.png'"
                            alt="Travelers"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>

            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRafThrottle } from '../helpers/useRafThrottle'

const sectionRef = ref(null)

const bgScale = ref(1.12)
const peopleScale = ref(1)
const peopleY = ref(0)

const updateDepthEffect = () => {
    const section = sectionRef.value

    if (!section) {
        return
    }

    const rect = section.getBoundingClientRect()
    const windowHeight = window.innerHeight

    const progress = Math.min(
        Math.max((windowHeight - rect.top) / (windowHeight + rect.height), 0),
        1
    )

    bgScale.value = 1.16 - progress * 0.10
    peopleScale.value = 1.04 + progress * 0.10
    peopleY.value = -progress * 35
}


const handleScroll = useRafThrottle(updateDepthEffect)

onMounted(() => {
    window.addEventListener('scroll', handleScroll, {
        passive: true
    })

    updateDepthEffect()
})

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
})
</script>