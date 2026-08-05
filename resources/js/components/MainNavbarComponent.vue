<template>
    <nav
        class="navbar navbar-expand-lg fixed-top travel-navbar"
        :class="{ 'travel-navbar-scrolled': isScrolled || isMenuOpen }"
    >
        <div class="container">
            <a class="navbar-brand travel-brand" href="/">
                <span class="brand-mark">T</span>
                <span>TravelLux</span>
            </a>

            <button
                class="navbar-toggler travel-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                @click="toggleMenu"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="collapse navbar-collapse" :class="{show: isMenuOpen}" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link travel-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link travel-link" href="/destinations">Destinations</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link travel-link" href="/#experiences">Experiences</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link travel-link" href="/#about">About</a>
                    </li>
                    <li class="nav-item my-3 my-lg-0">
                       <div class="nav-date-picker">
                            <span>📅</span>

                            <input ref="dateInput" v-model="dateRange" type="text" placeholder="Travel dates" readonly>
                        </div>
                    </li>
                    <li class="nav-item ms-lg-4 my-3 my-lg-0">
                        <form class="nav-search" @submit.prevent="submitSearch">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Search trips"
                            >
                            <button type="submit">⌕</button>
                        </form>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="/booking" class="btn nav-book-btn rounded-pill px-4">
                            Book now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>

<script setup>
import flatpickr from 'flatpickr'
import 'flatpickr/dist/flatpickr.min.css'
import { ref, onMounted, onUnmounted } from 'vue'
import { useRafThrottle } from '../helpers/useRafThrottle'

const isScrolled = ref(false)
const isMenuOpen = ref(false)
const search = ref('')
const dateInput = ref(null)
const dateRange = ref('')

const handleScroll = useRafThrottle(() => {
    isScrolled.value = window.scrollY > 40
})

const submitSearch = () => {
    const params = new URLSearchParams()

    if (search.value.trim()) {
        params.append('search', search.value.trim())
    }

    if (dateRange.value) {
        params.append('dates', dateRange.value)
    }

    window.location.href = `/destinations?${params.toString()}`
}

const toggleMenu = () => {
    isMenuOpen.value = !isMenuOpen.value
}

onMounted(() => {
    flatpickr(dateInput.value, {
        mode: 'range',
        dateFormat: 'd.m.y',
        minDate: 'today',
        onChange: (selectedDates, dateStr) => {
            dateRange.value = dateStr
        }
    })
    handleScroll()
    window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
})
</script>