import $ from 'jquery'
import 'bootstrap'
import 'bootstrap/dist/css/bootstrap.min.css'


window.$ = $
window.jQuery = $

import { createApp } from 'vue'

import MainNavbar from '../components/MainNavbarComponent.vue'
import HeroSlider from '../components/HeroSlider.vue'
import LuxuryShowcase from '../components/LuxuryShowcase.vue'
import DestinationCarousel from '../components/DestinationCarousel.vue'
import MinimalCarousel from '../components/MinimalCarousel.vue'
import TravelVideoSection from '../components/TravelVideoSection.vue'
import TravelStats from '../components/TravelStats.vue'
import ExperienceCarousel from '../components/ExperienceCarousel.vue'
import DepthTravelSection from '../components/DepthTravelSection.vue'

const app = createApp({})

app.component('main-navbar', MainNavbar)
app.component('hero-slider', HeroSlider)
app.component('luxury-showcase', LuxuryShowcase)
app.component('destination-carousel', DestinationCarousel)
app.component('minimal-carousel', MinimalCarousel)
app.component('travel-video-section', TravelVideoSection)
app.component('travel-stats', TravelStats)
app.component('experience-carousel', ExperienceCarousel)
app.component('depth-travel-section', DepthTravelSection)

app.mount('#app')