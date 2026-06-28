<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Luxury Travel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if($heroDestinations->first()?->optimized_hero_image)
        <link rel="preload" as="image" href="{{ $heroDestinations->first()->optimized_hero_image }}" fetchpriority="high">
    @else
        <link rel="preload" as="image" href="{{ $heroDestinations->first()?->hero_image }}" fetchpriority="high">
    @endif


</head>

<body>

    <!-- MAIN -->
    <div id="app">
        <!-- NAVBAR -->
        <main-navbar></main-navbar>
        <!-- HERO -->
        <hero-slider :slides='@json($heroDestinations)'></hero-slider>

        
        <luxury-showcase></luxury-showcase>

        <!-- CAROUSEL 1 -->
        <section class="py-5 bg-dark">

            <div class="container">

                <h2 class="section-title">
                    Popular Destinations
                </h2>
                <destination-carousel :initial-destinations='@json($popularDestinations)'></destination-carousel>

            </div>

        </section>

        <!-- CAROUSEL 2 -->
        <section class="py-5 bg-light">

            <div class="container">

                <h2 class="section-title-dark">
                    Travel Packages
                </h2>

                <minimal-carousel :initial-destinations='@json($featuredDestinations)'></minimal-carousel>


            </div>

        </section>


        <section>

            <travel-video-section></travel-video-section>

        </section>

        <travel-stats></travel-stats>

        <!-- CAROUSEL 3 -->
        <section class="py-5 experience-section">

            <div class="container">

                <h2 class="section-title">
                    Premium Experiences
                </h2>

                <experience-carousel :initial-destinations='@json($experienceDestinations)'></experience-carousel>

            </div>

        </section>

        <depth-travel-section></depth-travel-section>

    </div>

    @include('parts.footer')

</body>
</html>