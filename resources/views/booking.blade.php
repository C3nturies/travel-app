<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Booking | TravelLux</title>

    @vite(['resources/scss/app.scss', 'resources/js/pages/booking.js'])
</head>

<body>
<div id="app">

    <main-navbar></main-navbar>

    <booking-form slug="{{ $slug }}" :initial-destinations='@json($destinations)'></booking-form>

    @include('parts.footer')

</div>
</body>
</html>