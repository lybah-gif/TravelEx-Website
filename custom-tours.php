<?php
// Custom Tours Page (Flights, Hotels, Holiday Packages)
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Custom Holiday Packages & Tours — TravelEx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . '/inc/header.php'; ?>

    <!-- Hero Section -->
    <section class="section-padding" style="margin-top:70px; background: linear-gradient(to right, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.3) 100%), url('https://images.unsplash.com/photo-1499678329028-101435549a4e?auto=format&fit=crop&w=1920&q=80') center/cover; padding: 120px 0;">
        <div class="container text-white text-center">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Bespoke Holiday Packages</h1>
            <p class="lead mb-4 mx-auto" style="max-width: 650px; color: rgba(255,255,255,0.9);" data-aos="fade-up" data-aos-delay="100">From flights to handpicked 5-star hotels, we meticulously craft international itineraries tailored to your unique travel style.</p>
            <a href="#destinations" class="btn btn-premium-orange" data-aos="fade-up" data-aos-delay="200">Start Planning</a>
        </div>
    </section>

    <!-- Services Overview -->
    <section id="destinations" class="section-padding bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-subtitle">OUR PROCESS</span>
                <h2 class="section-title">How we craft your <em>perfect escape</em></h2>
                <div class="accent-line mx-auto"></div>
            </div>

            <div class="row g-4 mb-5 pb-5">
                <!-- Flights -->
                <div class="col-md-4 text-center" data-aos="fade-up">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0,175,240,0.05); color: var(--navy);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849Z"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold brand-text-navy">Flights</h5>
                    <p class="text-muted small px-3">We partner with top global airlines to secure the best routes, corporate rates, and baggage allowances for your journey.</p>
                </div>
                
                <!-- Hotels -->
                <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0,175,240,0.05); color: var(--navy);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5V4zM1 6a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5H1.5a.5.5 0 0 1-.5-.5V6zM1.5 9h13v5h-13V9z"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold brand-text-navy">Hotels</h5>
                    <p class="text-muted small px-3">From boutique city center hotels to luxury beachfront resorts, we handpick accommodations that fit your budget and style.</p>
                </div>

                <!-- Custom Itineraries -->
                <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 50%; background: rgba(0,175,240,0.05); color: var(--navy);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8l3-4z"/>
                            <path fill-rule="evenodd" d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold brand-text-navy">Holiday Packages</h5>
                    <p class="text-muted small px-3">We handle the logistics—transfers, sightseeing, and dining—so you can focus entirely on enjoying your vacation.</p>
                </div>
            </div>

            <div class="row align-items-center bg-light rounded" style="overflow:hidden;">
                <div class="col-lg-6 p-0">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80" alt="Travel Destination" class="img-fluid" style="height: 100%; min-height: 400px; object-fit: cover;">
                </div>
                <div class="col-lg-6 p-5">
                    <span class="section-subtitle">LET'S CO-CREATE</span>
                    <h2 class="fw-bold brand-text-navy mb-4">Your dream holiday, meticulously planned.</h2>
                    <p class="text-muted small mb-4">Whether you're looking for a romantic getaway to the Maldives, a cultural exploration across Europe, or an adventurous trip to the mountains, our custom holiday packages are designed around you.</p>
                    <ul class="list-unstyled mb-4 small text-muted">
                        <li class="mb-2">✓ Custom daily itineraries</li>
                        <li class="mb-2">✓ 24/7 dedicated travel support</li>
                        <li class="mb-2">✓ Handpicked, verified accommodations</li>
                    </ul>
                    <a href="https://wa.me/923111444192?text=I%20want%20to%20plan%20a%20custom%20holiday%20package." class="btn btn-premium-orange" target="_blank">Start a WhatsApp Consultation</a>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/inc/footer.php'; ?>
