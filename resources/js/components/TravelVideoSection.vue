<template>

    <section class="travel-video-section">

        <div class="container">

            <div class="row align-items-center">

                <!-- TEXT -->

                <div class="col-lg-5 mb-5 mb-lg-0">

                    <span class="video-subtitle">
                        PREMIUM EXPERIENCES
                    </span>

                    <h2 class="video-title">
                        Discover places that feel unreal
                    </h2>

                    <p class="video-description">

                        Explore breathtaking destinations with curated luxury experiences,
                        unforgettable adventures and cinematic landscapes around the globe.

                    </p>

                    <button class="btn btn-warning rounded-pill px-5 py-3">

                        Explore more

                    </button>

                </div>

                <!-- VIDEO -->

                <div class="col-lg-7">

                    <div class="video-wrapper">

                      <video autoplay muted loop playsinline class="travel-video">
                            <source :src="'/images/destinations/paris/seagull-in-paris-2026-01-28-04-58-45-utc.mp4'"
                                type="video/mp4">
                        </video>
                        <!--<iframe width="560" height="315" src="https://www.youtube.com/embed/REDVbTQxMXo?si=hZhdPyRDukP_pYT2" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>-->

                    </div>

                </div>

            </div>

        </div>

    </section>

</template>