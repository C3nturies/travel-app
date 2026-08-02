<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destination Details | TravelLux</title>

    @vite(['resources/scss/app.scss', 'resources/js/pages/destination-details.js'])
</head>

<body>
<div id="app">

    <main-navbar></main-navbar>

    <destination-details :initial-destination='@json($destination)'></destination-details>


    @include('parts.footer')

</div>
</body>
</html>