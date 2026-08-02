<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations | TravelLux</title>

    @vite(['resources/scss/app.scss', 'resources/js/pages/destinations.js'])
</head>

<body>
<div id="app">

    <main-navbar></main-navbar>

    <section class="destinations-hero">
        <div class="container">
            <h1>Find your next journey</h1>
            <p>Explore curated destinations, luxury escapes and unforgettable travel packages.</p>
        </div>
    </section>

    <destination-listing :initial-destinations='@json($destinations)'></destination-listing>


    @include('parts.footer')

</div>
</body>
</html>