<?php
// Track form status messages if passed via GET routing parameters
$status = filter_var($_GET['status'] ?? '', FILTER_SANITIZE_STRING);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEx (TravelEx Air Services) | Premium Umrah & International Customized Tours</title>
    
    <meta name="description" content="Experience spiritual perfection with TravelEx. Premium 15-day and customized Umrah packages with 4★ and 5★ hotels close to the Haram. Explore customized international holiday tours to Turkey, Baku, Dubai, and Malaysia.">
    <meta name="keywords" content="TravelEx, Umrah packages Pakistan, Premium Umrah, Custom Tours, Turkey Tour, Baku Tour, Luxury Travel Agency Pakistan">
    <meta name="author" content="TravelEx Architecture Desk">
    
    <meta property="og:title" content="TravelEx | Premium Umrah & International Customized Tours">
    <meta property="og:description" content="Your spiritual milestone, handled with absolute care. Premium Umrah and tailored worldwide holiday departures with zero hidden fees.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://travelex.pk/">
    <meta property="og:image" content="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1200&q=80">
    
    <!-- CSS Core Framework Imports -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . '/inc/header.php'; ?>

    <!-- Global Alert Banners -->
    <?php if (!empty($status)): ?>
    <div class="container" style="margin-top: 100px; position: relative; z-index: 1040;">
        <?php if ($status === 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg mt-3 p-4" role="alert">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-3">✓</div>
                    <div>
                        <strong>Inquiry Authenticated!</strong><br>
                        <span class="small opacity-80">Connecting you seamlessly to our automated digital travel operations desk...</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="top: 1.5rem;"></button>
            </div>
        <?php elseif ($status === 'error'): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-lg mt-3 p-4 bg-danger text-white" role="alert">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-3">✖</div>
                    <div>
                        <strong>Validation Fault!</strong><br>
                        <span class="small opacity-80">Please confirm all vital input fields are properly filled and submit again.</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close" style="top: 1.5rem;"></button>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Hero Banner Section (Dribbble Layout) -->
    <section id="hero" class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Text elements -->
                <div class="col-lg-7 text-start" data-aos="fade-up" data-aos-duration="1000">
                    <span class="badge hero-badge text-uppercase mb-3 px-0 py-0 fw-semibold" style="background-color: transparent !important; color: var(--navy) !important; letter-spacing: 1.5px; font-size: 0.8rem; font-family: var(--serif); font-style: italic;">
                        spiritual journeys crafted with perfection
                    </span>
                    <h1 class="hero-main-title fw-bold">
                        Your Next Journey <em style="color: var(--navy);">Starts Here</em>
                    </h1>
                    <p class="hero-sub-title opacity-90">
                        Experience fully custom itineraries, handpicked 4★ & 5★ hotels close to the Haram, and transparent pricing without hidden fees.
                    </p>
                    
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <a href="#contact" class="btn-pill-white">
                            Plan my trip
                            <span class="circle-arrow">→</span>
                        </a>
                        <a href="tel:+9231111444192" class="text-white fw-bold text-decoration-none" style="font-size: 0.95rem;">
                            📞 +92 311 1444192
                        </a>
                    </div>
                    
                    <!-- Trusted Badge bottom left -->
                    <div class="trusted-badge-card" style="background: rgba(255,255,255,0.14); backdrop-filter: blur(12px); border-radius: 4px; padding: 1.25rem; max-width: 320px; margin-top: 3.5rem; border: 1px solid rgba(255,255,255,0.25);">
                        <div class="stars" style="color: var(--navy); margin-bottom:0.25rem; font-weight:800; font-size:0.78rem; letter-spacing:1px;">TRUSTED BY FAMILIES ★★★★★ 5.0</div>
                        <p style="font-size: 0.8rem; color: rgba(255,255,255,0.88); margin: 0; line-height: 1.5;">Based on 4,500+ pilgrims facilitated across Pakistan and beyond.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Row Section (Dribbble Layout: 4 tall vertical cards below hero) -->
    <section class="category-row-section">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <!-- Card 1 -->
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="vertical-category-card category-filter-trigger" data-filter="theme-grid">
                        <img src="https://images.unsplash.com/photo-1635829576353-1a14caec2f6f?q=80&w=765&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Masjib Nabavi">
                        <div class="vertical-category-content">
                            <span class="vertical-category-subtitle">Umrah</span>
                            <h3 class="vertical-category-title">Umrah Packages</h3>
                            <button class="vertical-category-btn-circle">→</button>
                        </div>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="vertical-category-card category-filter-trigger" data-filter="couple-grid">
                        <img src="https://plus.unsplash.com/premium_photo-1668461235886-ac071e6e5399?q=80&w=683&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Couple walking on a beach at sunset">
                        <div class="vertical-category-content">
                            <span class="vertical-category-subtitle">Couple Trips</span>
                            <h3 class="vertical-category-title">Couple Itineraries</h3>
                            <button class="vertical-category-btn-circle">→</button>
                        </div>
                    </div>
                </div>
                
                <!-- Card 3 -->
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="vertical-category-card category-filter-trigger" data-filter="road-grid">
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=600&q=80" alt="Camper van driving on an open road">
                        <div class="vertical-category-content">
                            <span class="vertical-category-subtitle">Road Trips</span>
                            <h3 class="vertical-category-title">Epic Road Trips</h3>
                            <button class="vertical-category-btn-circle">→</button>
                        </div>
                    </div>
                </div>
                
                <!-- Card 4 -->
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="vertical-category-card category-filter-trigger" data-filter="cruise-grid">
                        <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=600&q=80" alt="Cinque Terre seaside cliffs and village houses">
                        <div class="vertical-category-content">
                            <span class="vertical-category-subtitle">Beach Vacations</span>
                            <h3 class="vertical-category-title">Beach & Cruises</h3>
                            <button class="vertical-category-btn-circle">→</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid Filter Section (WHAT WE PLAN Dribbble Layout) -->
    <section id="gallery" class="section-padding bg-white pt-5">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-6 text-start" data-aos="fade-right">
                    <span class="section-subtitle">WHAT WE PLAN</span>
                            <h2 class="section-title">Whatever your family's looking for — <em>we've got a trip</em> for that.</h2>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <ul class="gallery-filter-pill-list">
                        <li class="gallery-filter-pill active" data-filter="all">All</li>
                        <li class="gallery-filter-pill" data-filter="theme-grid">Umrah Packages</li>
                        <li class="gallery-filter-pill" data-filter="couple-grid">Couples</li>
                        <li class="gallery-filter-pill" data-filter="road-grid">Road Trips</li>
                        <li class="gallery-filter-pill" data-filter="cruise-grid">Cruises</li>
                    </ul>
                </div>
            </div>
            
            <div class="row g-4 packages-grid">
                <!-- Grid Card 1 -->
                <div class="col-md-6 col-lg-4 package-item theme-grid" data-aos="zoom-in" data-aos-delay="100">
                    <div class="gallery-card select-package-btn" data-package="Umrah Economy Spiritual Essence">
                        <img src="https://images.unsplash.com/photo-1513072064285-240f87fa81e8?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Makkah Holy Mosque View">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">Economy Spiritual Essence</h4>
                            <p class="gallery-card-desc">15 Days Quad Sharing | 950m from Haram Courtyard</p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Card 2 -->
                <div class="col-md-6 col-lg-4 package-item theme-grid" data-aos="zoom-in" data-aos-delay="200">
                    <div class="gallery-card select-package-btn" data-package="Umrah 4 Star Deluxe Comfort">
                        <img src="https://images.unsplash.com/photo-1741506131058-533fcf894483?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Madinah Green Dome View">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">4★ Deluxe Comfort</h4>
                            <p class="gallery-card-desc">15 Days Triple / Double | 350m from Haram Courtyard</p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Card 3 -->
                <div class="col-md-6 col-lg-4 package-item theme-grid" data-aos="zoom-in" data-aos-delay="300">
                    <div class="gallery-card select-package-btn" data-package="Umrah 5 Star Elite VIP Luxury">
                        <img src="https://plus.unsplash.com/premium_photo-1661879252375-7c1db1932572?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Luxury Hotel Suites Makkah facing Holy Mosque">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">5★ Elite VIP Luxury</h4>
                            <p class="gallery-card-desc">10 Days Single / Double | Fronting Haram Courtyard</p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Card 4 -->
                <div class="col-md-6 col-lg-4 package-item road-grid" data-aos="zoom-in" data-aos-delay="400">
                    <div class="gallery-card select-package-btn" data-package="International Turkey Explorer">
                        <img src="https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=600&q=80" alt="Istanbul Turkey Skyline Galata Tower">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">Turkey Explorer</h4>
                            <p class="gallery-card-desc">7 Nights across Istanbul & Cappadocia</p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Card 5 -->
                <div class="col-md-6 col-lg-4 package-item couple-grid" data-aos="zoom-in" data-aos-delay="500">
                    <div class="gallery-card select-package-btn" data-package="International Scenic Malaysia">
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80" alt="Malaysia Tropical Beaches and Lagoon">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">Scenic Malaysia Journey</h4>
                            <p class="gallery-card-desc">6 Nights in Kuala Lumpur & Langkawi</p>
                        </div>
                    </div>
                </div>
                
                <!-- Grid Card 6 -->
                <div class="col-md-6 col-lg-4 package-item cruise-grid" data-aos="zoom-in" data-aos-delay="600">
                    <div class="gallery-card select-package-btn" data-package="International Dubai Premium">
                        <img src="https://images.unsplash.com/photo-1768463852017-921060ff24fe?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Dubai Downtown Marina and Yacht cruise skyline">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">Dubai Premium Holiday</h4>
                            <p class="gallery-card-desc">5 Nights Desert Safaris & Top Attractions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section (Dribbble Layout: warm beige section with custom step icons) -->
    <section id="how-it-works" class="section-padding bg-cream">
        <div class="container">
            <div class="text-start mb-5" data-aos="fade-up">
                <span class="section-subtitle">HOW IT WORKS</span>
                <h2 class="section-title">Four easy steps from <em>daydream</em> to departure.</h2>
                <div class="accent-line"></div>
            </div>
            
            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-card" style="border-radius: 8px;">
                        <span class="step-number-gold">01</span>
                        <div class="step-badge-icon-box">✍️</div>
                        <h3 class="step-title">Tell us your dream</h3>
                        <p class="step-desc">Share where you'd love to go, who's coming, and how you want it to feel.</p>
                    </div>
                </div>
                
                <!-- Step 2 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card" style="border-radius: 8px;">
                        <span class="step-number-gold">02</span>
                        <div class="step-badge-icon-box">🔧</div>
                        <h3 class="step-title">We craft the plan</h3>
                        <p class="step-desc">We hand-pick resorts, dates and the small details only experience teaches.</p>
                    </div>
                </div>
                
                <!-- Step 3 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-card" style="border-radius: 8px;">
                        <span class="step-number-gold">03</span>
                        <div class="step-badge-icon-box">✅</div>
                        <h3 class="step-title">Confirm & relax</h3>
                        <p class="step-desc">Approve the plan, we lock in everything, and send you a tidy itinerary.</p>
                    </div>
                </div>
                
                <!-- Step 4 -->
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-card" style="border-radius: 8px;">
                        <span class="step-number-gold">04</span>
                        <div class="step-badge-icon-box">🧳</div>
                        <h3 class="step-title">Pack & wander</h3>
                        <p class="step-desc">Show up at the airport — we're on call the whole trip.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Umrah Overview (Redesigned Capsule Layout) -->
    <section class="section-padding bg-cream">
        <div class="container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-8">
                    <span class="section-subtitle">UMRAH SERVICES</span>
                    <h2 class="section-title mb-2">Umrah Packages <em>Overview</em></h2>
                    
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="umrah/" class="btn btn-premium-orange">View Umrah Packages</a>
                </div>
            </div>

            <div class="row mt-2 g-4">
                <!-- 15 Days Umrah Card -->
                <div class="col-sm-6 col-lg-3">
                    <a href="umrah/15-days.php" class="umrah-package-card text-decoration-none">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius:8px;">
                            <div class="position-relative overflow-hidden" style="height: 160px;">
                                <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top w-100 h-100 object-fit-cover transition-transform" alt="15 Days Umrah">
                                <span class="badge position-absolute bg-navy text-white px-3 py-2 fw-semibold" style="border-radius: 4px; font-size: 0.7rem; letter-spacing: 0.5px; z-index: 3; top: 12px; left: 12px;">PESHAWAR DEPARTURE</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.25rem;">15 Days Umrah</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Spiritual quick break crafted for pilgrims seeking convenience and comfort.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="border-color: rgba(0,175,240,0.08) !important;">
                                    <span class="small fw-bold brand-text-orange d-inline-flex align-items-center gap-1">
                                        View Details <span class="arrow-transition">→</span>
                                    </span>
                                    <span class="small text-muted font-serif">Quick Break</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- 20 Days Umrah Card -->
                <div class="col-sm-6 col-lg-3">
                    <a href="umrah/20-days.php" class="umrah-package-card text-decoration-none">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius:8px;">
                            <div class="position-relative overflow-hidden" style="height: 160px;">
                                <img src="https://images.unsplash.com/photo-1677835214504-9648944c3e50?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top w-100 h-100 object-fit-cover transition-transform" alt="20 Days Umrah">
                                <span class="badge position-absolute bg-navy text-white px-3 py-2 fw-semibold" style="border-radius: 4px; font-size: 0.7rem; letter-spacing: 0.5px; z-index: 3; top: 12px; left: 12px;">ISLAMABAD DEPARTURE</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.25rem;">20 Days Umrah</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Our most popular package designed with optimal itinerary flow and luxury stays.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="border-color: rgba(0,175,240,0.08) !important;">
                                    <span class="small fw-bold brand-text-orange d-inline-flex align-items-center gap-1">
                                        View Details <span class="arrow-transition">→</span>
                                    </span>
                                    <span class="small text-muted font-serif">Popular Choice</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- 21 Days Umrah Card -->
                <div class="col-sm-6 col-lg-3">
                    <a href="umrah/21-days.php" class="umrah-package-card text-decoration-none">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius:8px;">
                            <div class="position-relative overflow-hidden" style="height: 160px;">
                                <img src="https://images.unsplash.com/photo-1738762051728-b83857743e77?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="21 Days Umrah">
                                <span class="badge position-absolute bg-navy text-white px-3 py-2 fw-semibold" style="border-radius: 4px; font-size: 0.7rem; letter-spacing: 0.5px; z-index: 3; top: 12px; left: 12px;">ISLAMABAD DEPARTURE</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.25rem;">21 Days Umrah</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Premium tier pilgrimage including stays at top-rated hotels near the Haram.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="border-color: rgba(0,175,240,0.08) !important;">
                                    <span class="small fw-bold brand-text-orange d-inline-flex align-items-center gap-1">
                                        View Details <span class="arrow-transition">→</span>
                                    </span>
                                    <span class="small text-muted font-serif">Premium Tier</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- 22 Days Umrah Card -->
                <div class="col-sm-6 col-lg-3">
                    <a href="umrah/22-days.php" class="umrah-package-card text-decoration-none">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden" style="border-radius:8px;">
                            <div class="position-relative overflow-hidden" style="height: 160px;">
                                <img src="https://images.unsplash.com/photo-1693729615649-f947b031817e?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top w-100 h-100 object-fit-cover transition-transform" alt="22 Days Umrah">
                                <span class="badge position-absolute bg-navy text-white px-3 py-2 fw-semibold" style="border-radius: 4px; font-size: 0.7rem; letter-spacing: 0.5px; z-index: 3; top: 12px; left: 12px;">ISLAMABAD DEPARTURE</span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.25rem;">22 Days Umrah</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Extended stay itinerary allowing peaceful prayers and immersive spiritual experience.</p>
                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top" style="border-color: rgba(0,175,240,0.08) !important;">
                                    <span class="small fw-bold brand-text-orange d-inline-flex align-items-center gap-1">
                                        View Details <span class="arrow-transition">→</span>
                                    </span>
                                    <span class="small text-muted font-serif">Extended Stay</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Core Services Section -->
    <section id="core-services" class="section-padding bg-white">
        <div class="container">
            <div class="row mb-4 align-items-end">
                <div class="col-md-8">
                    <span class="section-subtitle">OUR EXPERTISE</span>
                    <h2 class="section-title">Seamless travel solutions — <em>from visas to Umrah</em></h2>
                </div>
            </div>

            <div class="row g-4">
                <!-- Service 1: Umrah -->
                <div class="col-12 col-md-6 col-lg-3">
                    <a href="umrah/index.php" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 transition-hover" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 8px; border: 1px solid rgba(0,175,240,0.08) !important; overflow:hidden;">
                            <img src="https://images.unsplash.com/photo-1513072064285-240f87fa81e8?q=80&w=627&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="card-img-top" alt="Umrah Packages" style="height:180px; object-fit:cover;">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.15rem;">Umrah Packages</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Spiritual journeys crafted with perfection. 15 to 21-day options with premium stays.</p>
                                <span class="small fw-bold brand-text-orange mt-auto d-inline-flex align-items-center gap-1">Explore Packages <span class="arrow-transition">→</span></span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Service 2: Custom Tours -->
                <div class="col-12 col-md-6 col-lg-3">
                    <a href="custom-tours.php" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 transition-hover" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 8px; border: 1px solid rgba(0,175,240,0.08) !important; overflow:hidden;">
                            <img src="https://images.unsplash.com/photo-1499678329028-101435549a4e?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Custom Tours" style="height:180px; object-fit:cover;">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.15rem;">Custom Holidays</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Tailor-made international escapes. You dream it, we plan the perfect itinerary.</p>
                                <span class="small fw-bold brand-text-orange mt-auto d-inline-flex align-items-center gap-1">Plan Your Trip <span class="arrow-transition">→</span></span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Service 3: Visa -->
                <div class="col-12 col-md-6 col-lg-3">
                    <a href="visa-documents.php" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 transition-hover" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 8px; border: 1px solid rgba(0,175,240,0.08) !important; overflow:hidden;">
                            <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Visa Processing" style="height:180px; object-fit:cover;">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.15rem;">Visa Processing</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Hassle-free tourist and business visa assistance. High success rates globally.</p>
                                <span class="small fw-bold brand-text-orange mt-auto d-inline-flex align-items-center gap-1">Get Visa Help <span class="arrow-transition">→</span></span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Service 4: Flights -->
                <div class="col-12 col-md-6 col-lg-3">
                    <a href="#contact" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 transition-hover" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06); border-radius: 8px; border: 1px solid rgba(0,175,240,0.08) !important; overflow:hidden;">
                            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Flights & Hotels" style="height:180px; object-fit:cover;">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--navy); font-size: 1.15rem;">Flights & Hotels</h5>
                                <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">Best corporate and individual rates for global ticketing and hotel reservations.</p>
                                <span class="small fw-bold brand-text-orange mt-auto d-inline-flex align-items-center gap-1">Inquire Now <span class="arrow-transition">→</span></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section (Dribbble Layout: Metrics & Stats Navy Block) -->

    <section id="trust" class="section-padding bg-white pt-0">
        <div class="container">
            <div class="metrics-glow-card shadow-lg p-5" data-aos="zoom-in" data-aos-duration="1000" style="border-radius: 8px;">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-start">
                        <span class="section-subtitle" style="color: var(--orange) !important;">WHY FAMILIES CHOOSE US</span>
                        <h2 class="text-white mb-4" style="font-size: 2.65rem;">
                            Local hearts.<br><span class="brand-text-cursive text-white font-serif italic">Far reaching</span> ideas.
                        </h2>
                        
                        <div class="row g-4 mt-2">
                            <div class="col-6 col-md-4">
                                <div class="stats-number" style="font-size: 2.5rem;">4,500+</div>
                                <div class="stats-label" style="font-size: 0.7rem;">Pilgrims Planned</div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="stats-number" style="font-size: 2.5rem;">12+</div>
                                <div class="stats-label" style="font-size: 0.7rem;">Years Experience</div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="stats-number" style="font-size: 2.5rem;">5.0</div>
                                <div class="stats-label" style="font-size: 0.7rem;">Average Rating</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <!-- USP 1 -->
                            <div class="col-md-4">
                                <div class="metric-usp-card" style="border-radius: 8px;">
                                    <div class="metric-heart-badge">♥</div>
                                    <h4 class="metric-usp-title">Personal</h4>
                                    <p class="metric-usp-desc">Every itinerary hand-picked. We've actually been there.</p>
                                </div>
                            </div>
                            <!-- USP 2 -->
                            <div class="col-md-4">
                                <div class="metric-usp-card" style="border-radius: 8px;">
                                    <div class="metric-heart-badge" style="background-color: var(--cyan);">✓</div>
                                    <h4 class="metric-usp-title">Professional</h4>
                                    <p class="metric-usp-desc">Years of relationships with resorts, hotels close to Haram, and airline partners.</p>
                                </div>
                            </div>
                            <!-- USP 3 -->
                            <div class="col-md-4">
                                <div class="metric-usp-card" style="border-radius: 8px;">
                                    <div class="metric-heart-badge">📍</div>
                                    <h4 class="metric-usp-title">Local</h4>
                                    <p class="metric-usp-desc">Born and raised in Pakistan, planning premium trips around the world.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section (Dribbble Layout: Family travel, simply explained) -->
    <section id="faq" class="section-padding bg-white border-top">
        <div class="container">
            <div class="row g-5">
                <!-- Left panel -->
                <div class="col-lg-4 text-start faq-sidebar-box" data-aos="fade-right">
                    <span class="section-subtitle">FREQUENTLY ASKED</span>
                    <h2 class="section-title">Family travel, <em>simply</em> explained.</h2>
                    <p class="text-muted mb-4">A few of the questions we hear most from Pakistani families before their first trip with us.</p>
                    <a href="#contact" class="btn-faq-ask">
                        Ask us something <span class="arrow">→</span>
                    </a>
                </div>
                
                <!-- Right panel accordions -->
                <div class="col-lg-8" data-aos="fade-left">
                    <div class="accordion faq-accordion-custom" id="faqAccordionLayout">
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                    What documents are required to process an Umrah Visa?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    You will need a machine-readable passport valid for at least 6 months, a valid CNIC copy, passport-sized photographs against a white background, and an updated polio/vaccination certificate.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Are your listed prices all-inclusive?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    Yes, all published package prices include visa processing, return flights, hotel accommodations, and scheduled ground transportation as specified.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Can we customize travel dates and hotel selections?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    Absolutely. Our custom itinerary system allows you to choose your departure dates, extend your stay, or upgrade your hotels to fit your preferences.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    How do you verify hotel distances from the Haram?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    We measure all hotel distances directly from the main outer courtyard gates of the Haram to ensure complete transparency.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                    What ground transport options are included?
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    Economy packages feature air-conditioned shuttle buses, while Deluxe and VIP packages include premium train transfers or private family vehicles.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                                    Do you offer on-ground support teams during the pilgrimage?
                                </button>
                            </h3>
                            <div id="faq6" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordionLayout">
                                <div class="accordion-body">
                                    Yes, TravelEx maintains dedicated, multilingual support teams in both Makkah and Madinah to assist with check-ins, guidance, and emergencies.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Horizontal CTA Banner (Dribbble Layout: warm cream block) -->
            <div class="cta-luxury-banner" data-aos="zoom-in" data-aos-duration="1000" style="border-radius: 8px; margin-top: 5rem;">
                <div class="cta-banner-text text-start">
                    <h3 class="cta-banner-title" style="font-family: var(--sans); font-weight:800;">Ready to wander?</h3>
                    <p class="cta-banner-desc">Tell us where your family dreams of going. We'll handle the rest.</p>
                </div>
                <div class="cta-banner-actions">
                    <a href="#contact" class="cta-banner-btn-dark">
                        Start planning <span class="arrow">→</span>
                    </a>
                    <a href="mailto:info@travelex.pk" class="cta-banner-btn-white text-decoration-none">Email us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section (Dribbble Layout: travelers review overlapping cards) -->
    <section class="section-padding bg-cream">
        <div class="container">
            <div class="text-center max-content-width mx-auto mb-5" data-aos="fade-up">
                <span class="badge px-3 py-2 text-uppercase mb-2" style="background-color: rgba(0, 175, 240, 0.08); color: var(--cyan); font-size: 0.72rem; border-radius: 4px; font-weight:800;">
                    TRAVELERS REVIEW
                </span>
                <h2 class="section-title">Reviews from the adventures — <em>how we've made</em> family journeys unforgettable.</h2>
                <div class="accent-line mx-auto"></div>
            </div>
            
            <div class="row g-5 align-items-center">
                <!-- Left ratings card -->
                <div class="col-lg-4" data-aos="fade-right">
                    <div class="reviews-sidebar-card shadow-lg" style="border-radius: 8px;">
                        <div class="reviews-sidebar-score">5.0</div>
                        <div class="reviews-sidebar-stars">★★★★★</div>
                        <h3 class="reviews-sidebar-title" style="font-family: var(--sans);">TravelEx PK</h3>
                        <p class="text-white-50 small mb-4">Discover how we've helped families create memories that last a lifetime.</p>
                        
                        <!-- Avatars overlap -->
                        <div class="avatars-overlap">
                            <div class="avatar-overlap-item">FA</div>
                            <div class="avatar-overlap-item" style="background-color: var(--cyan);">AK</div>
                            <div class="avatar-overlap-item">MA</div>
                            <div class="avatar-overlap-item plus-count">100+</div>
                        </div>
                        
                        <a href="#contact" class="btn-sidebar-review text-decoration-none">Leave a Review</a>
                    </div>
                </div>
                
                <!-- Right reviews layout -->
                <div class="col-lg-8" data-aos="fade-left">
                    <div class="row g-4">
                        <!-- Review 1 -->
                        <div class="col-md-6">
                            <div class="review-card" style="border-radius: 8px; padding: 2.5rem;">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="review-card-stars">★★★★★</div>
                                        <span class="review-tag-pill">Umrah</span>
                                    </div>
                                    <p class="review-card-text">"Booking through TravelEx for my elderly parents was the best decision. The hotel was exactly 300 meters from the gate as promised, and the on-ground support team in Makkah was incredibly helpful throughout their stay."</p>
                                </div>
                                <div class="review-card-user mt-3">
                                    <div class="review-avatar-circle colored-1">FA</div>
                                    <div>
                                        <h5 class="review-user-name">Farhan Ahmed</h5>
                                        <span class="review-user-meta">Islamabad | Corporate Client</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Review 2 -->
                        <div class="col-md-6">
                            <div class="review-card" style="border-radius: 8px; padding: 2.5rem;">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="review-card-stars">★★★★★</div>
                                        <span class="review-tag-pill">Turkey</span>
                                    </div>
                                    <p class="review-card-text">"Our custom family tour to Turkey was planned down to the smallest detail. No hidden fees, great hotels, and quick communication whenever we had questions. Highly recommended!"</p>
                                </div>
                                <div class="review-card-user mt-3">
                                    <div class="review-avatar-circle colored-2">AK</div>
                                    <div>
                                        <h5 class="review-user-name">Dr. Amara Khan</h5>
                                        <span class="review-user-meta">Lahore | Family Traveler</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Insights Section -->
    <section id="blog" class="section-padding bg-white">
        <div class="container">
            <div class="text-center max-content-width mx-auto mb-5" data-aos="fade-up">
                <span class="section-subtitle">RESOURCE INSIGHTS</span>
                <h2 class="section-title">Travel Intelligence Guides</h2>
                <div class="accent-line mx-auto"></div>
                <p class="text-muted">Stay informed with direct guidelines regarding pilgrimage regulations, travel technologies, and customized trip insights.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="package-luxury-card" style="border-radius: 8px;">
                        <div class="package-card-image-wrap" style="height: 200px;">
                            <img src="https://images.unsplash.com/photo-1720195899208-d5555176d1d9?q=80&w=735&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Pilgrims packing checklist configuration">
                        </div>
                        <div class="package-card-body p-4">
                            <span class="badge bg-light text-dark mb-2 py-2 px-3 small" style="border-radius: 4px; font-size: 0.72rem;">Umrah Prep</span>
                            <h4 class="h5 fw-bold mb-2 mt-2" style="font-family:var(--sans);"><a href="#" class="text-dark text-decoration-none">Ultimate 2026 Packing Checklist for First-Time Pilgrims</a></h4>
                            <p class="text-muted small mb-0">Navigating your checklist can feel overwhelming. Discover essential documents, recommended footwear, and lightweight wear for a smooth journey...</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="package-luxury-card" style="border-radius: 8px;">
                        <div class="package-card-image-wrap" style="height: 200px;">
                            <img src="https://images.unsplash.com/photo-1771227241320-8fc5388259c7?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Smart device using travel apps">
                        </div>
                        <div class="package-card-body p-4">
                            <span class="badge bg-light text-dark mb-2 py-2 px-3 small" style="border-radius: 4px; font-size: 0.72rem;">Technology</span>
                            <h4 class="h5 fw-bold mb-2 mt-2" style="font-family:var(--sans);"><a href="#" class="text-dark text-decoration-none">Understanding the Nusuk App: A Simple Step-by-Step Guide</a></h4>
                            <p class="text-muted small mb-0">In this detailed guide, we break down how to register on the updated Nusuk platform, pick the best time slots, and ensure your spiritual journey remains smooth and stress-free...</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="package-luxury-card" style="border-radius: 8px;">
                        <div class="package-card-image-wrap" style="height: 200px;">
                            <img src="https://images.unsplash.com/photo-1589561454226-796a8aa89b05?q=80&w=1167&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Cappadocia Turkey landscape hot air balloons">
                        </div>
                        <div class="package-card-body p-4">
                            <span class="badge bg-light text-dark mb-2 py-2 px-3 small" style="border-radius: 4px; font-size: 0.72rem;">Custom Holiday</span>
                            <h4 class="h5 fw-bold mb-2 mt-2" style="font-family:var(--sans);"><a href="#" class="text-dark text-decoration-none">5 Hidden Gem Destinations in Turkey to Add to Your Itinerary</a></h4>
                            <p class="text-muted small mb-0">Move beyond standard tourist paths. Explore breathtaking coastal villages and ancient underground sites on your next customized escape...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-cream position-relative">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 text-start" data-aos="fade-right">
                    <span class="section-subtitle">CONNECT INSTANTLY</span>
                    <h2 class="section-title">Let's Co-Create Your <em>Custom Itinerary</em></h2>
                    <div class="accent-line"></div>
                    <p class="text-muted mb-4">Have specific requirements, custom group routing restrictions, or scheduling questions? Contact our head office operations team directly.</p>
                    
                        <div class="d-flex align-items-center mb-4">
                            <div class="contact-icon-box me-3">📍</div>
                            <div>
                                <h5 class="mb-0 small fw-bold" style="font-size: 0.95rem; color: var(--navy);">Head Office</h5>
                                <span class="small" style="font-size: 0.8rem; color: rgba(0,175,240,0.55);">Jamrud Road, Peshawar, Pakistan</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="contact-icon-box me-3">📞</div>
                            <div>
                                <h5 class="mb-0 small fw-bold" style="font-size: 0.95rem; color: var(--navy);">Central Help Desk</h5>
                                <span class="small d-block" style="font-size: 0.8rem; color: rgba(0,175,240,0.55);">+92 311 1444192</span>
                                <a href="mailto:info@travelex.pk" class="small" style="font-size: 0.8rem; color: rgba(0,175,240,0.55); text-decoration: none;">info@travelex.pk</a>
                            </div>
                        </div>
                    
                    <div class="p-4 mt-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-radius: 8px; border: 1px solid rgba(0,175,240,0.12); background: rgba(0,175,240,0.03);">
                        <div>
                            <h5 class="fw-bold mb-1 small" style="font-size: 0.95rem; color: var(--navy);">Prefer Direct Messaging?</h5>
                            <p class="small mb-0" style="font-size: 0.8rem; color: rgba(0,175,240,0.55);">Skip the form — chat directly with our operations lead on WhatsApp.</p>
                        </div>
                        <a href="https://wa.me/923111444192?text=Salam%20TravelEx" class="btn btn-premium-orange py-2 px-3 fw-bold small" style="font-size:0.85rem;" target="_blank">Chat on WhatsApp →</a>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card border-0 p-4 p-sm-5 bg-white shadow-lg" style="border-radius: 8px;">
                        <h3 class="form-card-title h4 mb-3">Submit Core Request File</h3>
                        <form action="process-inquiry.php" method="POST" id="footerInquiryForm">
                            <div class="mb-3">
                                <label for="contact_name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control px-3 py-2" id="contact_name" name="fullname" placeholder="Full name entry..." required minlength="3">
                            </div>
                            <div class="mb-3">
                                <label for="contact_phone" class="form-label">Active WhatsApp Number *</label>
                                <input type="tel" class="form-control px-3 py-2" id="contact_phone" name="phone" placeholder="Contact number..." required>
                            </div>
                            <div class="mb-3">
                                <label for="contact_package" class="form-label">Target Route Package Target *</label>
                                <select class="form-select px-3 py-2" id="contact_package" name="package" required>
                                    <option value="" disabled selected>Select category selection...</option>
                                    <option value="Umrah Economy Spiritual Essence">Economy Spiritual Essence (15 Days)</option>
                                    <option value="Umrah 4 Star Deluxe Comfort">4★ Deluxe Comfort (15 Days)</option>
                                    <option value="Umrah 5 Star Elite VIP Luxury">5★ Elite VIP Luxury (10 Days)</option>
                                    <option value="International Turkey Explorer">Turkey Explorer Layout (7 Nights)</option>
                                    <option value="International Baku Escape">Baku Escape Package (4 Nights)</option>
                                    <option value="International Scenic Malaysia">Scenic Malaysia Journey (6 Nights)</option>
                                    <option value="International Dubai Premium">Dubai Premium Holiday (5 Nights)</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="contact_comments" class="form-label">Message Requirements</label>
                                <textarea class="form-control px-3 py-2" id="contact_comments" name="comments" rows="3" placeholder="Please type explicit group requirements or routing notes here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-premium-orange w-100 py-3 fw-bold tracking-wide">Submit Inbound Request File</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/inc/footer.php'; ?>
