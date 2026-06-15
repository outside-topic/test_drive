@extends('components.layouts.home-layout')

@section('content')

@push('css')
    <style>
        /* .hc-swiper .swiper-slide {
            pointer-events: none;
        }

        .hc-swiper{
            .swiper-slide-active,
            .swiper-slide-prev,
            .swiper-slide-next {
                pointer-events: auto;
            }
        }

        .swiper-slide {
            z-index: 1;
        }

        .swiper-slide-active {
            z-index: 10;
        }

        .hc-swiper .swiper-slide {
            pointer-events: none;
            z-index: 1;
        }

        .hc-swiper .swiper-slide-active,
        .hc-swiper .swiper-slide-prev,
        .hc-swiper .swiper-slide-next {
            pointer-events: auto;
        }


        .hc-swiper .swiper-slide-active {
            z-index: 10;
        } */
    </style>
@endpush

<!-- Modern Premium Hero Section -->
<section class="modern-hero d-flex align-items-center">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center min-vh-lg-90">

            <!-- Left Text Content -->
            <div class="col-lg-6 py-5 py-lg-0 pe-lg-5 position-relative z-2">
                <div class="badge-premium-modern mb-4 d-inline-flex align-items-center gap-2">
                    <span class="pulse-dot"></span>
                    <span class="fw-semibold text-uppercase tracking-wider">New Professional Courses</span>
                </div>

                <h1 class="fw-bold hero-headline-modern text-navy mb-4">
                    Shape Your Career<br>
                    With <span class="text-gold position-relative">
                        World-Class
                    </span><br>
                    Learning
                </h1>

                <p class="text-muted mb-5 hero-text-modern pe-lg-5">
                    Empower your professional journey with accessible, high-quality education. Join our global network
                    of learners, industry experts, and proven curriculum.
                </p>

                <div class="hero-cta-group d-flex flex-column flex-sm-row gap-3 mb-5">
                    <a href="/courses" class="btn-primary-modern">Explore Programs <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    <a href="#" class="btn-outline-modern justify-content-center"><i class="fa-regular fa-circle-play me-2"></i> Watch Video</a>
                </div>

                <!-- Trust / Testimonial Group -->
                <div class="trust-indicators d-flex flex-column flex-sm-row align-items-sm-center gap-3 gap-sm-4 border-top pt-4 mt-2">
                    <div class="d-flex align-items-center avatar-group">
                        <img src={{ asset("/frontend/images/slider_img_1_1772698573785.png") }} alt="Student"
                            class="rounded-circle avatar-sm border border-2 border-white">
                        <img src={{asset("/frontend/images/slider_img_2_1772698622661.png")}} alt="Student"
                            class="rounded-circle avatar-sm border border-2 border-white">
                        <img src={{ asset("/frontend/images/slider_img_3_1772698654418.png") }} alt="Student"
                            class="rounded-circle avatar-sm border border-2 border-white">
                        <div
                            class="rounded-circle avatar-sm border border-2 border-white bg-light d-flex align-items-center justify-content-center text-navy fw-bold font-xs">
                            10k+
                        </div>
                    </div>
                    <div>
                        <div class="stars text-gold font-sm mb-1 d-flex gap-1">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <span class="font-sm text-muted fw-medium d-block">Trusted by students worldwide</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual Content -->
            <div class="col-lg-6 position-relative hero-visual-col">
                <!-- Background decorative shapes -->
                <div class="hero-shape-1 position-absolute"></div>
                <div class="hero-shape-2 position-absolute"></div>

                <!-- Main Image Collage -->
                <div class="hero-image-collage position-relative w-100 h-100">
                    <!-- Image 1 -->
                    <img src={{ asset("/frontend/images/slider_img_1_1772698573785.png") }}
                        class="collage-img-1 rounded-4 shadow-lg position-absolute" alt="Education">

                    <!-- Image 2 -->
                    <img src={{asset("/frontend/images/slider_img_2_1772698622661.png")}}
                        class="collage-img-2 rounded-4 shadow-lg position-absolute" alt="Learning">

                    <!-- Floating Stat Card 1 -->
                    <div
                        class="floating-stat-card glass-card position-absolute p-3 rounded-4 shadow d-flex align-items-center gap-3">
                        <div
                            class="icon-box bg-gold-light text-gold rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-graduation-cap fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-navy mb-0 lh-1">120+</h4>
                            <p class="text-muted font-sm mb-0">Top Instructors</p>
                        </div>
                    </div>

                    <!-- Floating Stat Card 2 -->
                    <div
                        class="floating-stat-card-2 glass-card position-absolute p-3 rounded-4 shadow d-flex align-items-center gap-3">
                        <div
                            class="icon-box bg-primary-light text-navy rounded-circle d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-book-open fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-navy mb-0 lh-1">40+</h4>
                            <p class="text-muted font-sm mb-0">Active Courses</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Programs Overview Section -->
<section class="programs-section py-5 bg-light position-relative z-2">
    <div class="container-fluid px-4 px-lg-5">
        <div class="text-center mb-5">
            <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                <span class="pulse-dot"></span>
                <span class="fw-semibold text-uppercase tracking-wider">Our Top Programs</span>
            </div>
            <h2 class="fw-bold text-navy font-heading display-6">Elevate Your Career Trajectory</h2>
            <p class="text-muted font-sm mx-auto" style="max-width: 600px;">Explore our flexible, globally recognized programs designed for working professionals to achieve their highest potential.</p>
        </div>

        <div class="horizontal-scroll-wrapper overflow-hidden" style="height: 100vh;">
            <div class="horizontal-scroll-container d-flex"
                style="width: max-content; height: 100vh; padding: 0 calc(50vw - min(40vw, 500px)); gap: 5vw;">

                <!-- Scroll Item 1: MBA Card (Horizontal) -->
                <div class="horizontal-scroll-item d-flex align-items-center justify-content-center"
                    style="width: min(80vw, 1000px); height: 100vh;">
                    <div class="w-100">
                        <div class="bg-white prog-ov-wrap rounded-4 shadow-sm position-relative transition-all border d-flex flex-column flex-md-row overflow-hidden program-row-card mx-auto"
                            style="width: 100%; max-height: 80vh;">
                            <!-- Left Accent Block -->
                            <div class="bg-primary-light left-prog-ov-block d-flex flex-column align-items-center justify-content-center p-4 p-lg-5 text-center flex-shrink-0"
                                style="width: 100%; max-width: 320px; border-right: 1px dashed rgba(0,0,0,0.1);">
                                <span class="badge bg-white text-navy rounded-pill px-3 py-2 font-xs fw-bold shadow-sm mb-3 border">Most Popular</span>
                                <h3 class="fw-bold text-navy font-heading display-4 mb-2">MBA</h3>
                                <p class="text-secondary-custom font-sm fw-semibold mb-0 text-uppercase tracking-wider"> Validated by EIU-Paris</p>
                            </div>

                            <!-- Content Box -->
                            <div class="p-4 p-lg-5 flex-grow-1 d-flex flex-column justify-content-center overflow-auto">
                                <ul class="list-unstyled mb-4 program-features text-secondary font-sm d-flex flex-wrap gap-x-4 gap-y-3 fw-medium"
                                    style="column-gap: 2rem;">
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i class="fa-regular fa-clock"></i></div> 12-18 Months
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-layer-group"></i></div> 31 Specializations
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-laptop-house"></i></div> Self paced-Distance Learning
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-briefcase"></i></div> 95% Job Placement
                                    </li>
                                    <li class="d-flex align-items-center gap-2 w-100 mt-2 p-3 bg-light rounded-3">
                                        <div class="icon-circle-sm bg-gold-light text-gold"><i
                                                class="fa-solid fa-sack-dollar"></i></div> <span
                                            class="fw-bold text-navy ms-1">$120K Average Salary Expectation</span>
                                    </li>
                                </ul>

                                <div
                                    class="d-flex gap-3 justify-content-end mt-auto align-items-center border-top pt-4">
                                    <a href="/mba" class="text-secondary hover-text-navy fw-semibold font-sm text-decoration-none transition-all me-3">Learn More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
                                    <a href="/courses?category=mba" class="btn btn-primary-modern px-5 py-2 font-sm justify-content-center fw-semibold shadow-sm hover-lift">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scroll Item 2: Masters Card (Horizontal) -->
                <div class="horizontal-scroll-item d-flex align-items-center justify-content-center"
                    style="width: min(80vw, 1000px); height: 100vh;">
                    <div class="w-100">
                        <div class="bg-white rounded-4 shadow-sm position-relative transition-all border d-flex flex-column flex-md-row overflow-hidden program-row-card mx-auto"
                            style="width: 100%; max-height: 80vh;">
                            <!-- Left Accent Block -->
                            <div class="bg-primary-light left-prog-ov-block d-flex flex-column align-items-center justify-content-center p-4 p-lg-5 text-center flex-shrink-0"
                                style="width: 100%; max-width: 320px; border-right: 1px dashed rgba(0,0,0,0.1);">
                                <h3 class="fw-bold text-navy font-heading display-4 mb-2 mt-4">Master's</h3>
                                <p class="text-secondary-custom font-sm fw-semibold mb-0 text-uppercase tracking-wider"> Validated by EIU-Paris</p>
                            </div>

                            <!-- Content Box -->
                            <div class="p-4 p-lg-5 flex-grow-1 d-flex flex-column justify-content-center overflow-auto">
                                <ul class="list-unstyled mb-4 program-features text-secondary font-sm d-flex flex-wrap gap-x-4 gap-y-3 fw-medium"
                                    style="column-gap: 2rem;">
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-regular fa-clock"></i></div> 12-18 Months
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-layer-group"></i></div> 13 Specializations
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-laptop-house"></i></div> Self Paced- Distance
                                        Learning
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-check-circle"></i></div> 92% Completion Rate
                                    </li>
                                    <li class="d-flex align-items-center gap-2 w-100 mt-2 p-3 bg-light rounded-3">
                                        <div class="icon-circle-sm bg-gold-light text-gold"><i
                                                class="fa-solid fa-sack-dollar"></i></div> <span
                                            class="fw-bold text-navy ms-1">$85K Average Salary Expectation</span>
                                    </li>
                                </ul>

                                <div class="d-flex gap-3 justify-content-end mt-auto align-items-center border-top pt-4">
                                    <a href="/masters" class="text-secondary hover-text-navy fw-semibold font-sm text-decoration-none transition-all me-3">Learn More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
                                    <a href="/courses?category=mba"
                                        class="btn btn-primary-modern px-5 py-2 font-sm justify-content-center fw-semibold shadow-sm hover-lift">Apply
                                        Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scroll Item 3: DBA Card (Horizontal) -->
                <div class="horizontal-scroll-item d-flex align-items-center justify-content-center"
                    style="width: min(80vw, 1000px); height: 100vh;">
                    <div class="w-100">
                        <div class="bg-navy text-white rounded-4 position-relative transition-all d-flex flex-column flex-md-row overflow-hidden program-row-card border-0 mx-auto"
                            style="width: 100%; max-height: 80vh;">
                            <!-- Left Accent Block (Elite) -->
                            <div
                                class="bg-primary-light left-prog-ov-block d-flex flex-column align-items-center justify-content-center p-4 p-lg-5 text-center flex-shrink-0">
                                <span class="badge text-white rounded-pill px-3 py-2 font-xs fw-bold shadow-sm mb-3"
                                    style="background-color: var(--secondary-color);">Elite</span>
                                <h3 class="fw-bold text-color-primary font-heading display-4 mb-2">DBA</h3>
                                <p class="text-gold font-xs fw-semibold mb-0 text-uppercase tracking-wider px-2"
                                    style="color: var(--secondary-color) !important;">Doctorate of Business
                                    Administration</p>
                            </div>

                            <!-- Content Box -->
                            <div
                                class="p-4 text-color-primary p-lg-5 flex-grow-1 d-flex flex-column justify-content-center position-relative z-1 overflow-auto bg-white">
                                <ul class="list-unstyled mb-4 program-features text-secondary font-sm d-flex flex-wrap gap-x-4 gap-y-3 fw-medium"
                                    style="column-gap: 2rem;">
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-microscope"></i></div> Research Based
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-book-journal-whills"></i></div> Publication Based
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-award"></i></div> Honorary Doctorate
                                    </li>
                                    <li class="d-flex align-items-center gap-2 flex-grow-1" style="flex-basis: 40%;">
                                        <div class="icon-circle-sm bg-primary-light text-navy"><i
                                                class="fa-solid fa-chart-line"></i></div> 88% Research Success
                                    </li>
                                    <li class="d-flex align-items-center gap-2 w-100 mt-2 p-3 bg-light rounded-3"
                                        style="background-color: rgba(255,255,255,0.05);">
                                        <div class="icon-circle-sm text-white"
                                            style="background-color:var(--accent-color);"><i
                                                class="fa-solid fa-sack-dollar"></i></div> <span
                                            class="fw-bold text-navy ms-1">$150K Average Salary Expectation</span>
                                    </li>
                                </ul>

                                <div class="d-flex gap-3 justify-content-end mt-auto align-items-center border-top pt-4"
                                    style="border-color: rgba(255,255,255,0.1) !important;">
                                    <a href="/doctorate" class="text-color-primary fw-semibold font-sm text-decoration-none transition-all me-3 hover-text-gold">Learn
                                        More <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
                                    {{-- <a href="#" class="btn btn-primary-modern text-navy px-5 py-2 font-sm justify-content-center fw-semibold shadow-sm hover-lift border-0" style="background-color:var(--accent-color);">Apply Now</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Highlights Section -->
<section class="features-highlight py-5 bg-white position-relative shadow-sm z-3">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row g-4 justify-content-center">
            <!-- Feature 1 -->
            <div class="col-md-4 col-sm-6">
                <div class="feature-card d-flex align-items-center gap-3 p-3 rounded-4 transition-all">
                    <div
                        class="feature-icon-wrapper bg-primary-light text-navy rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="fa-solid fa-wallet fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-navy mb-1 font-heading">Installment Facility</h5>
                        <p class="text-muted font-sm mb-0">Flexible payment options available</p>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-4 col-sm-6">
                <div class="feature-card d-flex align-items-center gap-3 p-3 rounded-4 transition-all">
                    <div
                        class="feature-icon-wrapper bg-gold-light text-gold rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="fa-solid fa-laptop-code fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-navy mb-1 font-heading">Practical Focused Curriculum</h5>
                        <p class="text-muted font-sm mb-0">Learn applicable real-world skills</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-4 col-sm-6">
                <div class="feature-card d-flex align-items-center gap-3 p-3 rounded-4 transition-all">
                    <div
                        class="feature-icon-wrapper bg-primary-light text-navy rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                        <i class="fa-solid fa-mobile-screen fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-navy mb-1 font-heading">Mobile Friendly Learning</h5>
                        <p class="text-muted font-sm mb-0">Access courses anytime, anywhere</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Programs Bento Grid Section -->
<section class="about-programs-grid py-5 position-relative bg-white z-2 overflow-hidden border-top">
    <div class="container-fluid px-4 px-lg-5 my-lg-4">

        <!-- Center Header -->
        <div class="text-center mb-5 mx-auto" style="max-width: 850px;">
            <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                <span class="pulse-dot"></span>
                <span class="fw-semibold text-uppercase tracking-wider">About Our programs</span>
            </div>
            <h2 class="fw-bold text-navy font-heading display-6 mb-4">World Class MBA & Master's for Global Career</h2>
            <p class="text-muted font-sm mb-3" style="line-height: 1.8;">
                World-class MBA programs and best-in-class master's programs that are validated, quality-assured,
                and degree-awarded by European International University, Paris. Want to accelerate your career globally?
                Join any of the programs and become a globally recognized MBA or Master's graduate in different
                professional domains.
            </p>
            <p class="text-muted font-sm mb-0" style="line-height: 1.8;">
                The DBA program is also provided by World Academy, UK under the certification of Wilmington
                Metropolitan University, California, USA.
            </p>
        </div>

        <!-- Bento Grid Layout -->
        <div class="about-bento-grid">

            <!-- Main Image Box -->
            <div class="bento-img bg-light rounded-4 position-relative overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format&fit=crop"
                    class="w-100 h-100 object-fit-cover transition-all bento-image-hover" alt="Graduation"
                    style="min-height: 350px;">

                <!-- Floating Glass Badge -->
                <div
                    class="global-badge-bento position-absolute p-3 rounded-4 shadow-lg d-flex align-items-center gap-3">
                    <div class="bg-white text-navy bg-opacity-25 d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px; border-radius: 50%;">
                        <i class="fa-solid fa-globe fs-5 text-white"></i>
                    </div>
                    <div class="pe-2">
                        <h4 class="fw-bold text-white mb-0 lh-1 font-heading">Global</h4>
                        <span class="font-sm fw-medium text-white-50">Recognition</span>
                    </div>
                </div>
            </div>

            <!-- Feature 1 -->
            <div
                class="bento-feat feat-1 bg-white rounded-4 border p-4 shadow-sm d-flex align-items-center gap-4 transition-all hover-lift">
                <div
                    class="icon-circle-lg bg-secondary-light text-secondary-custom rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-microscope fs-4"></i>
                </div>
                <p class="fw-medium text-navy mb-0 font-sm" style="line-height: 1.6;">Doctorate of Business
                    Administration (DBA) program Validated, Quality Assured, & Degree Awarded by Wilmington
                    Metropolitan University, California, USA</p>
            </div>

            <!-- Feature 2 -->
            <div
                class="bento-feat feat-2 bg-white rounded-4 border p-4 shadow-sm d-flex align-items-center gap-4 transition-all hover-lift">
                <div
                    class="icon-circle-lg bg-primary-light text-primary rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-award fs-4"></i>
                </div>
                <p class="fw-medium text-navy mb-0 font-sm" style="line-height: 1.6;">MBA/Master's program Validated,
                    Quality Assured, & Degree Awarded by EIU-Paris</p>
            </div>

            <!-- Feature 3 -->
            <div
                class="bento-feat feat-3 bg-white rounded-4 border p-4 shadow-sm d-flex align-items-center gap-4 transition-all hover-lift">
                <div
                    class="icon-circle-lg bg-gold-light text-gold rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-hand-holding-dollar fs-4"></i>
                </div>
                <p class="fw-medium text-navy mb-0 font-sm" style="line-height: 1.6;">Affordable Fees & Payment Plan
                    (Scholarship Available)</p>
            </div>

            <!-- Feature 4 -->
            <div
                class="bento-feat feat-4 bg-white rounded-4 border p-4 shadow-sm d-flex align-items-center gap-4 transition-all hover-lift">
                <div
                    class="icon-circle-lg bg-primary-light text-primary rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
                <p class="fw-medium text-navy mb-0 font-sm" style="line-height: 1.6;">Trusted by Thousands of
                    Professionals</p>
            </div>

            <!-- Feature 5 -->
            <div
                class="bento-feat feat-5 bg-white rounded-4 border p-4 shadow-sm d-flex align-items-center gap-4 transition-all hover-lift">
                <div
                    class="icon-circle-lg bg-secondary-light text-secondary-custom rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-building-columns fs-4"></i>
                </div>
                <p class="fw-medium text-navy mb-0 font-sm" style="line-height: 1.6;">Accepted by Thousands of
                    corporations</p>
            </div>

        </div>
    </div>
</section>

<!-- Most Popular Courses Section -->
<section class="popular-courses py-5 position-relative z-2 bg-light">
    <div class="container-fluid px-4 px-lg-5 my-lg-4">
        <div class="text-center mb-5 mx-auto" style="max-width: 850px;">
            <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                <span class="pulse-dot"></span>
                <span class="fw-semibold text-uppercase tracking-wider">Top Rated</span>
            </div>
            <h2 class="fw-bold text-navy font-heading display-6 mb-4">Most Popular Courses</h2>
            <p class="text-muted font-sm mb-0">Explore our highly sought-after professional development programs
                tailored for ambitious learners.</p>
        </div>

        <div class="swiper hc-swiper">
            <div class="swiper-wrapper">

                @foreach ($courses as $course)
                    <div class="swiper-slide">
                        <x-frontend.course-card :course="$course" :popular_course=true />
                    </div>               
                @endforeach

            </div>
        </div>
    </div>
</section>

<!-- Programs Tabs Section -->
<section class="programs-tabs-section py-5 position-relative z-2 bg-white">
    <div class="container-fluid px-4 px-lg-5 my-lg-4">
        <div class="text-center mb-5 mx-auto" style="max-width: 850px;">
            <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                <span class="pulse-dot"></span>
                <span class="fw-semibold text-uppercase tracking-wider">Explore Options</span>
            </div>
            <h2 class="fw-bold text-navy font-heading display-6 mb-4">Program Categories</h2>
        </div>

        <!-- Tabs Nav -->
        <ul class="nav nav-pills justify-content-center gap-2 gap-md-3 mb-5 premium-tabs" id="programsTab"
            role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active premium-tab-btn" id="p-mba-tab" data-bs-toggle="pill"
                    data-bs-target="#p-mba" type="button" role="tab" aria-controls="p-mba"
                    aria-selected="true">MBA</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link premium-tab-btn" id="p-masters-tab" data-bs-toggle="pill"
                    data-bs-target="#p-masters" type="button" role="tab" aria-controls="p-masters"
                    aria-selected="false">Masters</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link premium-tab-btn" id="p-dba-tab" data-bs-toggle="pill" data-bs-target="#p-dba"
                    type="button" role="tab" aria-controls="p-dba" aria-selected="false">DBA</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link premium-tab-btn" id="p-practitioners-tab" data-bs-toggle="pill"
                    data-bs-target="#p-practitioners" type="button" role="tab" aria-controls="p-practitioners"
                    aria-selected="false">Practitioners Doctorate</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link premium-tab-btn" id="p-honorary-tab" data-bs-toggle="pill"
                    data-bs-target="#p-honorary" type="button" role="tab" aria-controls="p-honorary"
                    aria-selected="false">Honorary Doctorate</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link premium-tab-btn" id="p-certificate-tab" data-bs-toggle="pill"
                    data-bs-target="#p-certificate" type="button" role="tab" aria-controls="p-certificate"
                    aria-selected="false">Professional Certificate</button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content" id="programsTabContent">

            <div class="tab-pane fade show active" id="p-mba" role="tabpanel" aria-labelledby="p-mba-tab" tabindex="0">
                <div class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg">
                    <!-- Background Overlay -->
                    <div class="premium-pane-bg"></div>

                    <div class="row g-4 align-items-center position-relative z-1">
                        <!-- Left: Description & Features -->
                        <div class="col-lg-7">
                            <div class="">
                                <div class="badge bg-color-accent rounded-pill px-3 py-3 text-white font-xs fw-bold mb-3 shadow-sm text-navy">
                                    Master of Business Administration</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Master of Business Administration (MBA)
                                </h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    If you are interested in pursuing a Master's in Business Administration (MBA)
                                    degree, but you don't have the time or resources to attend a traditional program,
                                    you might consider a self-study based program. Self-study online is a flexible and
                                    convenient way to learn the core concepts and skills of business administration,
                                    such as accounting, finance, marketing, strategy, leadership, Entrepreneurship,
                                    Business Administration etc.
                                </p>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    You can study at your own pace, from anywhere in the world, and choose from 32
                                    specialized areas. Whether you want to start your own business, move into a
                                    leadership role, or switch industries, this MBA degree can help you get there. This
                                    recognized credential will boost your resume and salary potential.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Self-Paced
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Distance Learning
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> 32 Specializations
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Globally Recognized
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Partial Scholarship
                                                Available
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a href="/courses?category=mba"
                                        class="btn btn-primary-modern px-5 shadow-gold bg-white text-color-secondary">Apply
                                        Now</a>
                                    <a href="/mba" class="btn btn-outline-white px-5 bg-color-accent">Learn More</a>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Stats Grid -->
                        <div class="col-lg-5">
                            <div class="program-stats-grid glass-stats-grid">
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-star fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Top Rated</h6>
                                    <span class="font-xs text-white-50">Program</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-calendar-check fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">12-18</h6>
                                    <span class="font-xs text-white-50">Months</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-layer-group fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">32+</h6>
                                    <span class="font-xs text-white-50">Specializations</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-clock fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Flexible</h6>
                                    <span class="font-xs text-white-50">Schedule</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-user-tie fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Expert</h6>
                                    <span class="font-xs text-white-50">Faculty</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-briefcase fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Career</h6>
                                    <span class="font-xs text-white-50">Support</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="p-masters" role="tabpanel" aria-labelledby="p-masters-tab" tabindex="0">
                <div
                    class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg masters-pane">
                    <!-- Background Overlay -->
                    <div class="premium-pane-bg masters-bg"></div>

                    <div class="row g-4 align-items-center position-relative z-1">
                        <!-- Left: Description & Features -->
                        <div class="col-lg-7">
                            <div class="pe-lg-4">
                                <div
                                    class="badge bg-color-accent text-navy rounded-pill px-3 py-3 text-white font-xs fw-bold mb-3 shadow-sm">
                                    Master's programs</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Master's programs</h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    If you are looking for a way to advance your career and learn new skills, you might
                                    want to consider pursuing a master's degree through distance learning. Distance
                                    learning or self-paced learning programs allow you to study at your own pace, any
                                    time & from anywhere in the world with minimal costs. You can choose from 13 areas
                                    of specialization that we are currently offering (Master's/Master of Science).
                                </p>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    Self-study online programs also offer flexibility and convenience, as you can
                                    access the course materials and assignments anytime and anywhere. And with the chat
                                    option, you will be assisted throughout the process. The program is ideally designed
                                    for professionals who want to enhance their knowledge and credentials, without
                                    sacrificing their work or personal commitments.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Self-Paced Learning
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Study Anywhere
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Minimal Costs
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Chat Support
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a href="/courses?category=masters" class="btn btn-primary-modern px-5 shadow-gold bg-white text-color-secondary">Apply Now</a>
                                    <a href="/masters" class="btn btn-outline-white px-5 bg-color-accent">Learn More</a>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Stats Grid -->
                        <div class="col-lg-5">
                            <div class="program-stats-grid glass-stats-grid">
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-star fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Flexible</h6>
                                    <span class="font-xs text-white-50">Learning</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-graduation-cap fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Master's</h6>
                                    <span class="font-xs text-white-50">programs</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-layer-group fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">13</h6>
                                    <span class="font-xs text-white-50">Specializations</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-cloud fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">100%</h6>
                                    <span class="font-xs text-white-50">Online</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-laptop-house fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Distance</h6>
                                    <span class="font-xs text-white-50">Learning</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-user-tie fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Professional</h6>
                                    <span class="font-xs text-white-50">Focus</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-comments fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">24/7 Chat</h6>
                                    <span class="font-xs text-white-50">Support</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-balance-scale fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Work-Life</h6>
                                    <span class="font-xs text-white-50">Balance</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="p-dba" role="tabpanel" aria-labelledby="p-dba-tab" tabindex="0">
                <div class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg dba-pane">
                    <div class="premium-pane-bg dba-bg"></div>
                    <div class="row g-4 align-items-center position-relative z-1">
                        <div class="col-lg-7">
                            <div class="pe-lg-4">
                                <div class="badge bg-color-accent text-navy rounded-pill px-3 py-3 font-xs fw-bold mb-3 shadow-sm">
                                    Research-Based Professional Degree</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Doctorate in Business Administration
                                    (DBA)</h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    DBA Self Paced is a program that allows you to earn a Doctor of Business
                                    Administration degree from the comfort of your home or office. Interact with your
                                    supervisor through online discussion. This Research based professional degree is
                                    designed for working professionals who want to advance their careers, enhance their
                                    skills, and contribute to the field of business administration.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Affordable Fees
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Partial Scholarship
                                                Available
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Instalment Payment
                                                Option
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Connect with the
                                                Supervisor
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Opportunity to Attend
                                                Convocation
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a href="/doctorate#dba" class="btn btn-outline-white px-5 bg-color-accent">Learn More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="program-stats-grid glass-stats-grid">
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-graduation-cap fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Doctoral</h6>
                                    <span class="font-xs text-white-50">Degree</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-award fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">DBA</h6>
                                    <span class="font-xs text-white-50">Program</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-microscope fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Research</h6>
                                    <span class="font-xs text-white-50">Doctorate</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-cloud fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">100%</h6>
                                    <span class="font-xs text-white-50">Online</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-users-viewfinder fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">1:1</h6>
                                    <span class="font-xs text-white-50">Supervision</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-book-open fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Research</h6>
                                    <span class="font-xs text-white-50">Focus</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="p-practitioners" role="tabpanel" aria-labelledby="p-practitioners-tab" tabindex="0">
                <div class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg practitioners-pane">
                    <div class="premium-pane-bg practitioners-bg"></div>
                    <div class="row g-4 align-items-center position-relative z-1">
                        <div class="col-lg-7">
                            <div class="pe-lg-4">
                                <div class="badge bg-color-accent text-navy rounded-pill px-3 py-3 font-xs fw-bold mb-3 shadow-sm">
                                    Practice-Based Research</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Practitioners Doctorate</h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    Are you looking for a way to advance your career in the field of practice-based
                                    research? Do you want to earn a Practitioners Doctorate degree without compromising
                                    your work-life balance? If so, you might be interested in our self paced program
                                    that offers flexible and personalized learning opportunities.
                                </p>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    Your prior contribution of extensive research on a specific scholarly work such as
                                    publication, article, books or a book chapter shall be presented as thesis to
                                    external examiner for defense.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-12">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Affordable Fees
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Partial Scholarship
                                                Available
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Instalment Payment
                                                Option
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a href="/doctorate#publication-doctorate" class="btn btn-outline-white px-5 bg-color-accent">Learn More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="program-stats-grid glass-stats-grid">
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-vials fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Practice</h6>
                                    <span class="font-xs text-white-50">Based</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-user-graduate fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Doctorate</h6>
                                    <span class="font-xs text-white-50">Program</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-magnifying-glass-chart fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Prior</h6>
                                    <span class="font-xs text-white-50">Research</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-cloud fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">100%</h6>
                                    <span class="font-xs text-white-50">Online</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-shield-halved fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">External</h6>
                                    <span class="font-xs text-white-50">Defense</span>
                                </div>
                                <div
                                    class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div
                                        class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-network-wired fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Multi</h6>
                                    <span class="font-xs text-white-50">Disciplinary</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="p-honorary" role="tabpanel" aria-labelledby="p-honorary-tab" tabindex="0">
                <div class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg honorary-pane">
                    <div class="premium-pane-bg honorary-bg"></div>
                    <div class="row g-4 align-items-center position-relative z-1">
                        <div class="col-lg-7">
                            <div class="pe-lg-4">
                                <div class="badge bg-color-accent text-navy rounded-pill px-3 py-3 font-xs fw-bold mb-3 shadow-sm">
                                    Recognition of Excellence</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Honorary Doctorate for Scholars</h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    Are you looking for a way to advance your career in the field of scholarly
                                    excellence? Do you want to earn an Honorary Doctorate degree that recognizes your
                                    prestigious contributions and achievements? This recognition is awarded to
                                    individuals who have made significant impact in their respective fields through
                                    research, leadership, or social contribution.
                                </p>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    Your life-long dedication and contributions to the global community shall be
                                    evaluated through your portfolio of work. This prestigious award is a testament to
                                    your professional journey and scholarly excellence.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-12">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Affordable Fees
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Partial Scholarship Available
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Instalment Payment Option
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a href="/doctorate#honorary-doctorate" class="btn btn-outline-white px-5 bg-color-accent">Learn More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="program-stats-grid glass-stats-grid">
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-medal fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Prestigious</h6>
                                    <span class="font-xs text-white-50">Honor</span>
                                </div>
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-scroll fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Honorary</h6>
                                    <span class="font-xs text-white-50">Doctorate</span>
                                </div>
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-hand-holding-heart fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Scholarly</h6>
                                    <span class="font-xs text-white-50">Recognition</span>
                                </div>
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-earth-americas fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Global</h6>
                                    <span class="font-xs text-white-50">Award</span>
                                </div>
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-white mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-star-of-life fs-5"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Honor</h6>
                                    <span class="font-xs text-white-50">Based</span>
                                </div>
                                <div class="stat-card-mini glass-card-premium border-0 rounded-4 p-3 shadow-sm text-center">
                                    <div class="icon-circle-lg bg-white bg-opacity-10 text-gold mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="fa-solid fa-trophy fs-5 text-gold"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-0">Excellence</h6>
                                    <span class="font-xs text-white-50">Award</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="p-certificate" role="tabpanel" aria-labelledby="p-certificate-tab" tabindex="0">
                <div class="premium-tab-pane-inner p-4 p-lg-5 rounded-4 overflow-hidden position-relative shadow-lg certificate-pane">
                    <div class="premium-pane-bg certificate-bg"></div>
                    <div class="row g-4 align-items-center position-relative z-1">
                        <div class="col-lg-7">
                            <div class="pe-lg-4">
                                <div class="badge bg-color-accent text-navy rounded-pill px-3 py-3 font-xs fw-bold mb-3 shadow-sm"> Industry Expert Designed</div>
                                <h3 class="fw-bold text-white font-heading mb-3">Certified Credential Program</h3>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    The courses has been designed to gain specialized knowledge and training in a
                                    specific field or industry. You will find comprehensive curriculum, designed by
                                    industry expert, can help you gain competitive edge in the job market.
                                </p>
                                <p class="text-white opacity-75 mb-4" style="line-height: 1.8;">
                                    To update your professional standards, or explore a new career path, a certificate
                                    course can help you achieve your goals and advance your career. Not only that, you
                                    will also become member of global professional community where you connect and be
                                    aware of the global practices.
                                </p>

                                <div class="row g-3 mb-5">
                                    <div class="col-12">
                                        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Affordable Fees
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Partial Scholarship Available
                                            </li>
                                            <li class="d-flex align-items-center gap-2 text-white fw-medium font-sm">
                                                <i class="fa-solid fa-circle-check text-gold"></i> Instalment Payment Option
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex gap-3">
                                    <a target="_blank" href="https://worldacademy.uk/courses" class="btn btn-primary-modern px-5 shadow-gold bg-white text-color-secondary">Apply Now</a>                                
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="glass-card-premium rounded-4 p-4 shadow-sm h-100">
                                <h5 class="fw-bold text-white mb-4 border-bottom border-white border-opacity-10 pb-2">
                                    <i class="fa-solid fa-certificate text-gold me-2"></i> Certification Bodies
                                </h5>
                                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                                    <li class="d-flex align-items-start gap-3">
                                        <div
                                            class="icon-circle-sm bg-white bg-opacity-10 text-gold flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle">
                                            <i class="fa-solid fa-check fs-xs"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white font-sm fw-bold mb-0">ProfQual, UK</h6>
                                            <small class="text-white opacity-50">Professional Qualifications</small>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-start gap-3">
                                        <div
                                            class="icon-circle-sm bg-white bg-opacity-10 text-gold flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle">
                                            <i class="fa-solid fa-check fs-xs"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white font-sm fw-bold mb-0">Cambridge Academy of
                                                Professionals, UK</h6>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-start gap-3">
                                        <div
                                            class="icon-circle-sm bg-white bg-opacity-10 text-gold flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle">
                                            <i class="fa-solid fa-check fs-xs"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white font-sm fw-bold mb-0">National Human Resource Certification Academy (NHRCA)
                                            </h6>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-start gap-3">
                                        <div class="icon-circle-sm bg-white bg-opacity-10 text-gold flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle">
                                            <i class="fa-solid fa-check fs-xs"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white font-sm fw-bold mb-0">SHRM-USA, ATD-USA, HRCI-USA, NPMAUK</h6>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-start gap-3">
                                        <div class="icon-circle-sm bg-white bg-opacity-10 text-gold flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle">
                                            <i class="fa-solid fa-check fs-xs"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-white font-sm fw-bold mb-0">Academy of Business English &
                                                Communication</h6>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5 my-5" id="meetingSchedule">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div id="tidycal-embed" data-path="worldacademy/course-information-discussion">
                </div>
            </div>
            <div class="col-md-6">
                <div class="hs-contact-card">

                    <h3 class="hs-contact-title text-center">REGISTER NOW</h3>
                    <p class="hs-contact-subtitle text-center">
                        Get a free registration
                    </p>

                    <x-forms.form class="row g-4" method="POST" action="/registry-form">

                        <input name="user_time" id="user_time" hidden>
                        <input name="user_timezone" id="user_timezone" hidden>

                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="hs-contact-label">Full Name</label>
                            <input type="text" name="name" class="form-control hs-contact-input" placeholder="Your name">
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="hs-contact-label">Email Address</label>
                            <input type="email" name="email" class="form-control hs-contact-input" placeholder="Your email">
                        </div>

                        <!-- Subject -->
                        <div class="col-12">
                            <label class="hs-contact-label">Interested Program</label>
                            <select name="course_id" class="form-control">
                                <option value="">Select Program</option>
                                @foreach ($allCourses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="col-12">
                            <label class="hs-contact-label">Message</label>
                            <textarea rows="5" name="message" class="form-control hs-contact-input" placeholder="Write your message..."></textarea>
                        </div>

                        <!-- Button -->
                        <div class="col-12 text-center">
                            <button type="submit" class="hs-contact-btn px-5 py-2">
                                Send Message
                            </button>
                        </div>

                    </x-forms.form>

                </div>
            </div>
        </div>
    </div>
</section>


<!-- Scholarship Section -->
<section class="scholarship-section py-5 position-relative overflow-hidden">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="scholarship-glass-card text-center">
                    <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2"
                        style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2);">
                        <span class="pulse-dot bg-color-accent"></span>
                        <span class="fw-semibold text-uppercase tracking-wider text-white">Scholarship Available</span>
                    </div>
                    <h2 class="display-4 fw-bold text-white font-heading mb-4 glow-text">Transform Your Future with
                        Education</h2>
                    <p class="lead text-glass-light mb-5 px-lg-5">Don't let financial barriers stop your academic
                        journey. Apply for our partial scholarships and unlock opportunities for professional growth and
                        career advancement.</p>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#documentsModal" class="btn btn-brand-accent px-5 py-3 shadow-lg">
                            Apply for Scholarship <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Decorative Elements -->
    <div class="position-absolute top-50 start-0 translate-middle-y ps-4 opacity-10 d-none d-lg-block"
        style="z-index: 0;">
        <i class="fa-solid fa-graduation-cap" style="font-size: 10rem; transform: rotate(-20deg);"></i>
    </div>
    <div class="position-absolute top-50 end-0 translate-middle-y pe-4 opacity-10 d-none d-lg-block"
        style="z-index: 0;">
        <i class="fa-solid fa-certificate" style="font-size: 10rem; transform: rotate(15deg);"></i>
    </div>
</section>


<x-frontend.scholarship-modal />

@push("js")
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const now = new Date();
      const time = now.toISOString();
      const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

      // set for ALL user_time inputs
      document.querySelectorAll('[name="user_time"]').forEach(input => {
          input.value = time;
      });

      // set for ALL user_timezone inputs
      document.querySelectorAll('[name="user_timezone"]').forEach(input => {
          input.value = timezone;
      });
    });
  </script>
@endpush

@endsection
