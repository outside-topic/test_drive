@extends('components.layouts.home-layout')



@section('content')

{{-- top swiper slider start --}}

<!-- Slider main container -->
<div class="swiper mba-info-swiper-container">
    <!-- Additional required wrapper -->
    <div class="swiper-wrapper">

        <div class="swiper-slide d-flex align-items-center" style="background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ asset('frontend/images/mba_slider_v2_one.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 100vh; width: 100%;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="content col-md-8 text-white text-center">
                        <h2>Consulting</h2>
                        <p>Gain critical problem-solving skills and learn to navigate complex business challenges. Our MBA equips you to advise companies with confidence and clarity.</p>
                        <a href="/#meetingSchedule" class="btn text-dark bg-white">Book a Free Consultant</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="swiper-slide d-flex align-items-center" style="background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ asset('frontend/images/mba_slider_v2_two.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 100vh; width: 100%;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="content col-md-8 text-white text-center">
                        <h2>Strategy</h2>
                        <p>Master the art of strategic thinking and long-term planning. Develop the tools to lead organizations through change and competitive markets.</p>
                        <a href="/#meetingSchedule" class="btn text-dark bg-white">Book a Free Consultant</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="swiper-slide d-flex align-items-center" style="background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)),  url('{{ asset('frontend/images/mba_slider_v2_three.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 100vh; width: 100%;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="content col-md-8 text-white text-center">
                        <h2>Investment</h2>
                        <p>GUnderstand financial markets, capital allocation, and risk management. Learn how smart investment decisions drive sustainable business growth.</p>
                        <a href="/#meetingSchedule" class="btn text-dark bg-white">Book a Free Consultant</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="swiper-slide d-flex align-items-center" style="background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)),  url('{{ asset('frontend/images/mba_slider_v2_four.webp') }}'); background-position: center; background-size: cover; background-repeat: no-repeat; min-height: 100vh; width: 100%;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="content col-md-8 text-white text-center">
                        <h2>Growth</h2>
                        <p>Unlock business potential through innovation, leadership, and scalability. Our MBA helps you build a mindset focused on sustainable success.</p>
                        <a href="/#meetingSchedule" class="btn text-dark bg-white">Book a Free Consultant</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
{{-- top swiper slider end --}}


<section class="edu-hi-section">
    <div class="container">
        <div class="edu-hi-wrapper">
            <div class="edu-hi-grid">

                <div class="edu-hi-item">
                    <div class="edu-hi-icon">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div class="edu-hi-text">
                        <div class="edu-hi-title">Duration</div>
                        <div class="edu-hi-desc">12 – 18 Months</div>
                    </div>
                </div>

                <div class="edu-hi-item">
                    <div class="edu-hi-icon">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div class="edu-hi-text">
                        <div class="edu-hi-title">Learning Mode</div>
                        <div class="edu-hi-desc">Self Paced Learning System</div>
                    </div>
                </div>

                <div class="edu-hi-item">
                    <div class="edu-hi-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div class="edu-hi-text">
                        <div class="edu-hi-title">Payment</div>
                        <div class="edu-hi-desc">Full Payment or Installment Facility</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- Section 2: Program Overview -->
<section class="mba-introduction py-5 bg-white">
    <div class="container py-lg-5">
        <div class="row g-5 align-items-center">

            <div class="col-12 text-center">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <span class="pulse-dot"></span>
                    <span class="fw-semibold text-uppercase tracking-wider">Program Overview</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">Empowering Global Professionals</h2>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">
                    World Academy is offering the MBA program which is designed and provided to professionals who wants
                    to equip themselves with skills, knowledge and experience needed to succeed in the global business
                    environment.
                </p>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">
                    We aim in develop business leaders with a strategic perspective, analytical skills, and an
                    entrepreneurial mindset. The application-based curriculum will teach participants to think
                    critically, manage complex projects, and communicate effectively with diverse stakeholders.
                    Graduates of the program are prepared to take on leadership roles in a range of industries and
                    sectors, from finance and consulting to technology and healthcare
                </p>
                <p class="text-muted fs-5 mb-0" style="line-height: 1.8;">World Academy is the global partner of
                    European International University (EIU-Paris), which is globally acknowledged for its academic
                    excellence and ensures that participants are provided with a conducive learning experience that
                    fosters knowledge acquisition and skills development. EIU-Paris is ranked 55 among all the
                    universities in 2023 according to the CEO world Magazine. In addition, EIU-Paris has a QS STAR
                    rating of 5 stars for online learning and teaching quality and its graduates can obtain US and
                    Canadian equivalency for their degrees. EIU-Paris graduates also have direct access to UK dual
                    awards/qualifications.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section: Course Discovery CTA -->
<section class="mba-courses-cta py-4 position-relative overflow-hidden bg-white">
    <div class="container pb-lg-4 position-relative z-1">
        <div class="inner-course-cta rounded-4 p-4 text-center shadow-sm position-relative overflow-hidden border border-gold border-opacity-50 transition-all hover-lift d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
            <!-- Decorative Background Elements -->
            <div class="position-absolute top-0 end-0 w-50 h-100" style="background: radial-gradient(circle at right, rgba(212, 175, 55, 0.2), transparent 70%); z-index: 0; pointer-events: none;">
            </div>

            <div class="position-relative z-1 d-flex flex-column flex-md-row align-items-center gap-4 text-start w-100">
                <div class="icon-circle-lg bg-navy text-gold d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 shadow-sm"
                    style="width: 70px; height: 70px;">
                    <i class="fa-solid fa-graduation-cap fs-2"></i>
                </div>

                <div class="flex-grow-1 text-center text-md-start">
                    <h3 class="text-white fw-bold mb-2 font-heading">Ready to Start Your Journey?</h3>
                    <p class="text-white opacity-75 mb-0" style="font-size: 1.05rem;">
                        Dive into our comprehensive list of MBA specializations and find the perfect fit to accelerate your global career. Your future starts here.
                    </p>
                </div>

                <!-- Premium Animated CTA Button -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/courses?category=MBA') }}"
                        class="btn c-exp-btn neon-pulse inner-course-cta-btn text-gold px-4 py-3 fw-bold shadow-sm rounded-pill d-inline-flex align-items-center gap-3 transition-all shadow-sm"
                        style="border: none;">
                        <span>Explore All MBA Courses</span>
                        <div class="icon-circle-sm bg-white text-navy d-flex align-items-center justify-content-center rounded-circle"
                            style="width: 30px; height: 30px; transition: transform 0.3s ease;">
                            <i class="fa-solid fa-arrow-right fs-6"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .mba-courses-cta .btn-navy:hover .icon-circle-sm {
            transform: translateX(4px);
        }

        .mba-courses-cta .btn-navy:hover {
            box-shadow: 0 10px 20px rgba(39, 81, 96, 0.2) !important;
            transform: translateY(-2px);
        }

    </style>
</section>

<!-- Section: Programme Objectives -->
<section class="mba-objectives py-5 bg-light">
    <div class="container py-lg-5">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-bullseye text-navy"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">Programme Objective</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">Fueling Future Leaders With Real-World
                    Business Mastery</h2>
                <p class="text-muted fs-5 mx-auto" style="max-width: 850px; line-height: 1.8;">
                    Our MBA hones your mindset for strategic thinking, modern management, and confident decision-making.
                    It’s designed to shape agile professionals ready to lead in dynamic global markets.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- 1. Business centric mentality -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-gold transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-primary-light text-navy d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To enable delegates for business centric mentality</p>
                    </div>
                </div>
            </div>
            <!-- 2. Business acumen and its application -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-navy transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-gold-light text-gold d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To ensure the learning of business acumen and its
                            application</p>
                    </div>
                </div>
            </div>
            <!-- 3. Modern management technique -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-gold transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-secondary-light text-secondary-custom d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-gears"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To learn modern management technique</p>
                    </div>
                </div>
            </div>
            <!-- 4. Skills set for application -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-navy transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-primary-light text-navy d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To enable the skills set of delegate for application of
                            their learning</p>
                    </div>
                </div>
            </div>
            <!-- 5. Applying different tools -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-gold transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-gold-light text-gold d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To equip delegates for applying different tools in their
                            workplace</p>
                    </div>
                </div>
            </div>
            <!-- 6. Career acceleration -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-navy transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-secondary-light text-secondary-custom d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-rocket"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To accelerate individual career through globally
                            recognized higher level certification</p>
                    </div>
                </div>
            </div>
            <!-- 7. Analytical and business decisions -->
            <div class="col-md-6 col-lg-4">
                <div
                    class="objective-card-v3 p-4 rounded-4 bg-white shadow-sm h-100 border-top border-4 border-gold transition-all hover-lift">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box-sm rounded-circle bg-primary-light text-navy d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                        </div>
                        <p class="mb-0 fw-semibold text-navy">To make delegates more analytical and to make them capable
                            for business decisions</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Programme Goals -->
<section class="mba-goals py-5 bg-white">
    <div class="container py-lg-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="goals-image-container position-relative">
                    <div class="goals-bg-accent"></div>
                    <img src={{asset("/frontend/images/mba-goals.png")}} alt="MBA Leadership Goals"
                        class="img-fluid rounded-4 shadow-lg position-relative z-1">
                    <div
                        class="goals-badge position-absolute bottom-0 end-0 mb-4 me-4 bg-navy text-white p-3 rounded-3 shadow-lg z-2">
                        <h5 class="mb-0 fw-bold">11+ Key Skills</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-graduation-cap text-navy"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">Programme Goals</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-2 font-heading">Empowering Leaders for Global Excellence</h2>
                <p class="text-muted fs-5 mb-2" style="line-height: 1.8;">
                    The M.B.A. program structure enables delegates to acquire the following knowledge and transferable
                    skills:
                </p>

                <div class="goals-list-grid row g-3">
                    <div class="col-md-6">
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Essential & modern management skills for
                                    playing role as managerial level</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Adequate financial knowledge to play role in
                                    mid to senior level position</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Essential knowledge on business acumen and its
                                    application for business analysis</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Advanced supervisory and leadership skill to
                                    fit in the 21st century leader's filed</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Essential Competency to deal with business
                                    crisis in the post Covid world</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Essential Cost Management Skills for ensuring
                                    healthy bottom line</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled d-flex flex-column gap-3">
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Capability to innovative idea and strengthen
                                    business expansion through these</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Self-analysis, self-management and to
                                    Emotionally intelligent</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Expertise on analytical thinking and reasoning
                                    skills</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Critical thinking and problem-solving
                                    skills</span>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <i class="fa-solid fa-circle-check text-gold mt-1"></i>
                                <span class="text-navy fw-semibold small">Highly effective communication skills.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Programme Benefits -->
<section class="programme-benefits py-5 bg-navy position-relative overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden"
        style="opacity: 0.05; pointer-events: none;">
        <div class="position-absolute rounded-circle bg-white shadow-lg"
            style="width: 400px; height: 400px; top: -100px; right: -100px;"></div>
        <div class="position-absolute rounded-circle bg-gold shadow-lg"
            style="width: 300px; height: 300px; bottom: -50px; left: -100px;"></div>
    </div>

    <div class="container py-lg-5 position-relative z-1">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <div
                    class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 border-white border-opacity-25 border">
                    <i class="fa-solid fa-gift text-gold"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">Why Choose Us</span>
                </div>
                <h2 class="fw-bold display-5 mb-4 font-heading">Programme Benefits</h2>
                <p class="text-navy fs-5 mx-auto" style="max-width: 800px;">
                    Achieve excellence across every dimension of business management with our comprehensive
                    outcome-oriented benefits.
                </p>
            </div>
        </div>

        <div class="bento-grid mt-5">

            <!-- Item 1: Critical Understanding (Large 2x2 Focus) -->
            <div class="bento-item bento-span-2x2">
                <i class="fa-solid fa-brain bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-brain bento-icon"></i>
                    <h3 class="fw-bold text-white mb-3">Critical Understanding</h3>
                    <p class="text-white-50 fs-5 mb-0">Demonstrate critical understanding of management theories, modern
                        management practices and conceptual framework to apply those in the organization for smart
                        management of organization.</p>
                </div>
            </div>

            <!-- Item 2: Business & Finance (1x1) -->
            <div class="bento-item bento-span-1x1 border-gold border"
                style="border-color: rgba(212, 175, 55, 0.4) !important;">
                <i class="fa-solid fa-chart-line bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-chart-line bento-icon text-gold"></i>
                    <h5 class="fw-bold text-white mb-2">Business & Finance Mastery</h5>
                    <p class="text-white-50 small mb-0">Obtain a strong understanding of business and financial
                        knowledge to apply those for better business decision in the VUCA world.</p>
                </div>
            </div>

            <!-- Item 3: Modern Toolkit (1x1) -->
            <div class="bento-item bento-span-1x1">
                <i class="fa-solid fa-toolbox bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-toolbox bento-icon"></i>
                    <h5 class="fw-bold text-white mb-2">Modern Toolkit</h5>
                    <p class="text-white-50 small mb-0">Equip themselves with modern business management tools and
                        techniques to ensure sustainable organizational grow.</p>
                </div>
            </div>

            <!-- Item 4: Extraordinary Leadership (Wide 2x1) -->
            <div class="bento-item bento-span-2x1">
                <i class="fa-regular fa-star bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-regular fa-star bento-icon"></i>
                    <h4 class="fw-bold text-white mb-2">Extraordinary Leadership</h4>
                    <p class="text-white-50 mb-0">Demonstrate extra ordinary leadership role in the organization to lead
                        from the front.</p>
                </div>
            </div>

            <!-- Item 5: Customer Satisfaction (1x1) -->
            <div class="bento-item bento-span-1x1">
                <i class="fa-solid fa-people-arrows bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-people-arrows bento-icon"></i>
                    <h5 class="fw-bold text-white mb-2">Customer Satisfaction</h5>
                    <p class="text-white-50 small mb-0">Ensure end to end customer satisfaction to protect the interest
                        of all stakeholders of the business.</p>
                </div>
            </div>

            <!-- Item 6: Shareholder Value (1x1) -->
            <div class="bento-item bento-span-1x1">
                <i class="fa-solid fa-hand-holding-dollar bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-hand-holding-dollar bento-icon"></i>
                    <h5 class="fw-bold text-white mb-2">Shareholder Value</h5>
                    <p class="text-white-50 small mb-0">Ensure shareholders interest through strengthening the bottom
                        line of the business.</p>
                </div>
            </div>

            <!-- Item 7: Advanced Consulting (Wide 2x1) -->
            <div class="bento-item bento-span-2x1 border-color-secondary border border-2">
                <i class="fa-solid fa-lightbulb bento-bg-icon"></i>
                <div class="bento-content">
                    <i class="fa-solid fa-lightbulb bento-icon text-white"
                        style="color: var(--secondary-color) !important;"></i>
                    <h4 class="fw-bold text-white mb-2">Advanced Consulting</h4>
                    <p class="text-white-50 mb-0">Demonstrate advanced consulting capacity to apply organization
                        development intervention for the growth and sustainability of the organization.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section: Diverse Pathways Slider -->
<section class="travel-tour-section">

    <div id="travel-tsparticles"></div>

    <div class="travel-wrapper">

        <div class="travel-content">
            <h1>Diverse Pathways to Excellence!</h1>
            <p>
                Discover our wide range of globally recognized programs designed to empower professionals across
                various stages of their careers.
            </p>

            <a href="/courses?category=mba" class="travel-btn text-decoration-none text-color-secondary">Explore All MBA Courses</a>
        </div>

        <div class="travel-swiper swiper">
            <div class="swiper-wrapper">

                @foreach ($courses as $course)                    
                    <div class="swiper-slide travel-slide">

                        <div class="travel-cost">MBA</div>

                        <div class="travel-overlay">
                            <h3><a href="/course/{{ $course->id }}/{{ $course->slug }}" class="text-white text-decoration-none">{{ $course->name }}</a></h3>
                            <p>{{ $course->short_description }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</section>

<!-- Section: Entry Requirement -->
<section class="entry-requirements py-5 bg-light position-relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="position-absolute rounded-circle bg-navy opacity-10"
        style="width: 500px; height: 500px; top: -250px; left: -250px; pointer-events: none;"></div>
    <div class="position-absolute rounded-circle bg-gold opacity-10"
        style="width: 300px; height: 300px; bottom: -150px; right: -150px; pointer-events: none;"></div>

    <div class="container py-lg-5 position-relative z-1">
        <div class="row align-items-center g-5">

            <!-- Left Column: Title & Text -->
            <div class="col-lg-5">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-door-open text-navy"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">Entry Requirement</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">Unlock Your Potential With Simple Essentials
                </h2>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">
                    Designed for professionals from all fields—just bring your bachelor's degree, a year of experience,
                    and the drive to grow. We also welcome mature learners through a personalized pathway, so anyone
                    with ambition has a chance to thrive.
                </p>
                <a href="#admission-steps" class="btn btn-primary-modern px-5 py-3 shadow-sm rounded-pill mt-2">
                    View Admission Steps <i class="fa-solid fa-arrow-down ms-2"></i>
                </a>
            </div>

            <!-- Right Column: Requirement Items -->
            <div class="col-lg-7">
                <div class="requirement-list d-flex flex-column gap-3">

                    <!-- Req 1 -->
                    <div
                        class="requirement-item d-flex align-items-center p-4 bg-white rounded-4 shadow-sm hover-lift border-start border-4 border-navy">
                        <div class="req-icon-box bg-primary-light text-navy me-4 flex-shrink-0">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-navy mb-1">Bachelor's Degree</h5>
                            <p class="text-muted mb-0 small">Recognized Bachelor degree in any field.</p>
                        </div>
                    </div>

                    <!-- Req 2 -->
                    <div
                        class="requirement-item d-flex align-items-center p-4 bg-white rounded-4 shadow-sm hover-lift border-start border-4 border-gold">
                        <div class="req-icon-box bg-gold-light text-gold me-4 flex-shrink-0">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-navy mb-1">Work Experience</h5>
                            <p class="text-muted mb-0 small">At least 1 year of working experience.</p>
                        </div>
                    </div>

                    <!-- Req 3 -->
                    <div
                        class="requirement-item d-flex align-items-center p-4 bg-white rounded-4 shadow-sm hover-lift border-start border-4 border-color-secondary">
                        <div class="req-icon-box bg-secondary-light text-secondary-custom me-4 flex-shrink-0">
                            <i class="fa-solid fa-language"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-navy mb-1">Language Proficiency</h5>
                            <p class="text-muted mb-0 small">Sufficient English language proficiency.</p>
                        </div>
                    </div>

                    <!-- Req 4 -->
                    <div
                        class="requirement-item d-flex align-items-center p-4 bg-white rounded-4 shadow-sm hover-lift border-start border-4 border-navy">
                        <div class="req-icon-box bg-primary-light text-navy me-4 flex-shrink-0">
                            <i class="fa-solid fa-laptop"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-navy mb-1">Device Access</h5>
                            <p class="text-muted mb-0 small">Candidates must have a smart phone, laptop, or computer to
                                maintain activity.</p>
                        </div>
                    </div>

                    <!-- Req 5 -->
                    <div class="requirement-item d-flex align-items-center p-4 bg-white rounded-4 shadow-sm hover-lift border-start border-4 border-gold"
                        style="border-color: rgba(212, 175, 55, 0.4) !important;">
                        <div class="req-icon-box bg-gold-light text-gold me-4 flex-shrink-0">
                            <i class="fa-solid fa-users-viewfinder"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-navy mb-1">Mature Entry Route</h5>
                            <p class="text-muted mb-0 small">Done on case-by-case evaluation basis only.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Admission Steps -->
<section id="admission-steps" class="mba-admission-steps py-5">
    <div class="container py-lg-5">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-navy"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">How to Apply</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">Application & Admission procedure at a Glance
                </h2>
                <p class="text-muted fs-5 mx-auto" style="max-width: 800px;">
                    Follow these simple steps from selecting your desired MBA specialization to celebrating your
                    graduation with us.
                </p>
            </div>
        </div>

        <div class="premium-timeline mt-5">
            <!-- Step 01 -->
            <div class="timeline-item left">
                <div class="timeline-icon bg-navy text-gold fw-bold">01</div>
                <div class="timeline-content hover-lift border-start border-4 border-navy">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-mouse-pointer fs-5 me-2 text-gold"></i>Select your program</h4>
                    <p class="text-muted mb-0">Select any MBA from our wide variety of Specializations and submit the
                        required documents via email to apply.</p>
                </div>
            </div>

            <!-- Step 02 -->
            <div class="timeline-item right">
                <div class="timeline-icon bg-gold text-navy fw-bold">02</div>
                <div class="timeline-content hover-lift border-start border-4 border-gold">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-file-circle-check fs-5 me-2 text-navy"></i>Check Eligibility</h4>
                    <p class="text-muted mb-0">The required documents submitted by candidates will be assessed by the
                        Admission Committee to determine eligibility for the program along with the partial scholarship.
                    </p>
                </div>
            </div>

            <!-- Step 03 -->
            <div class="timeline-item left">
                <div class="timeline-icon fw-bold"
                    style="color: var(--secondary-color);">03</div>
                <div class="timeline-content hover-lift border-start border-4 border-color-secondary">
                    <h4 class="fw-bold text-navy mb-3"><i class="fa-solid fa-envelope-open-text fs-5 me-2"
                            style="color: var(--secondary-color);"></i>Confirmation Email</h4>
                    <p class="text-muted mb-0">An email confirmation will be sent regarding the decision of the
                        admission committee.</p>
                </div>
            </div>

            <!-- Step 04 -->
            <div class="timeline-item right">
                <div class="timeline-icon bg-navy text-gold fw-bold">04</div>
                <div class="timeline-content hover-lift border-start border-4 border-navy">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-file-invoice-dollar fs-5 me-2 text-gold"></i>Offer Letter & Invoice</h4>
                    <p class="text-muted mb-0">Selected Candidates will receive an offer letter for the program applied,
                        along with the invoice for the first payment.</p>
                </div>
            </div>

            <!-- Step 05 -->
            <div class="timeline-item left">
                <div class="timeline-icon bg-gold text-navy fw-bold">05</div>
                <div class="timeline-content hover-lift border-start border-4 border-gold">
                    <h4 class="fw-bold text-navy mb-3"><i class="fa-regular fa-credit-card fs-5 me-2 text-navy"></i>Make
                        Payment</h4>
                    <p class="text-muted mb-0">Pay the invoice amount and wait for the confirmation. Upon confirmation,
                        new participants' profile will be activated on the portal within 24hrs.</p>
                </div>
            </div>

            <!-- Step 06 -->
            <div class="timeline-item right">
                <div class="timeline-icon fw-bold"
                    style="color: var(--secondary-color);">06</div>
                <div class="timeline-content hover-lift border-start border-4 border-color-secondary">
                    <h4 class="fw-bold text-navy mb-3"><i class="fa-solid fa-envelope-circle-check fs-5 me-2"
                            style="color: var(--secondary-color);"></i>Receive Acceptance Letter</h4>
                    <p class="text-muted mb-0">From the day of payment, participants will get the Acceptance Letter
                        within 7-10 working days.</p>
                </div>
            </div>

            <!-- Step 07 -->
            <div class="timeline-item left">
                <div class="timeline-icon bg-navy text-gold fw-bold">07</div>
                <div class="timeline-content hover-lift border-start border-4 border-navy">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-laptop-file fs-5 me-2 text-gold"></i>Academic Orientation</h4>
                    <p class="text-muted mb-0">The Virtual orientation will be conducted as soon as the enrollment is
                        completed within 5 to 7 working days.</p>
                </div>
            </div>

            <!-- Step 08 -->
            <div class="timeline-item right">
                <div class="timeline-icon bg-gold text-navy fw-bold">08</div>
                <div class="timeline-content hover-lift border-start border-4 border-gold">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-book-open-reader fs-5 me-2 text-navy"></i>Start the Course</h4>
                    <p class="text-muted mb-0">After orientation participants will be fully prepared to begin the
                        program. Participants will also be connected with our team for any assistance.</p>
                </div>
            </div>

            <!-- Step 09 -->
            <div class="timeline-item left">
                <div class="timeline-icon fw-bold"
                    style="color: var(--secondary-color);">09</div>
                <div class="timeline-content hover-lift border-start border-4 border-color-secondary">
                    <h4 class="fw-bold text-navy mb-3"><i class="fa-solid fa-list-check fs-5 me-2"
                            style="color: var(--secondary-color);"></i>Graduation Requirements</h4>
                    <p class="text-muted mb-0">To earn a degree participants must complete all ECT reserved for the
                        program, pass on all the assignments and the ARP (Action Research Paper) with a minimum 2.5
                        cumulative GPA and fulfill all financial obligations.</p>
                </div>
            </div>

            <!-- Step 10 -->
            <div class="timeline-item right">
                <div class="timeline-icon bg-navy text-gold fw-bold">10</div>
                <div class="timeline-content hover-lift border-start border-4 border-navy">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-certificate fs-5 me-2 text-gold"></i>Certificate</h4>
                    <p class="text-muted mb-0">Official Certificate and Transcript (Electronic and Printed version)
                        shall be provided after successful completion of the program.</p>
                </div>
            </div>

            <!-- Step 11 -->
            <div class="timeline-item left">
                <div class="timeline-icon bg-gold text-navy fw-bold">11</div>
                <div class="timeline-content hover-lift border-start border-4 border-gold">
                    <h4 class="fw-bold text-navy mb-3"><i
                            class="fa-solid fa-user-graduate fs-5 me-2 text-navy"></i>Convocation</h4>
                    <p class="text-muted mb-0">After successful completion of the program, graduates can attend the
                        convocation ceremony which requires separate registration. Graduates are encouraged but it is
                        not mandatory.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section: Application Requirement -->
<section class="application-requirements py-5 position-relative overflow-hidden" style="background-color: #fff;">


    <div class="container py-lg-5 position-relative z-1">
        <div class="row justify-content-center mb-5 text-center">
            <div class="col-lg-8">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-check text-navy"></i>
                    <span class="fw-semibold text-uppercase tracking-wider">Required Documents</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">Application Requirement</h2>
                <p class="text-muted fs-5">
                    Please ensure you have the following documents ready in PDF or Image format before starting your
                    application process.
                </p>
            </div>
        </div>

        <div class="row g-4 pt-3">

            <!-- Req 01 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">01</div>
                        <div class="app-req-icon-circle text-navy">
                            <div class="icon-inner"><i class="fa-solid fa-file"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Certificates</h4>
                    <p class="text-muted small mb-0">Certified copies of results slips/transcripts and certificates of
                        previous Education (Bachelor’s degree/ PGD/HND/Diploma).</p>
                    <div class="app-req-accent bg-navy"></div>
                </div>
            </div>

            <!-- Req 02 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">02</div>
                        <div class="app-req-icon-circle text-gold">
                            <div class="icon-inner"><i class="fa-solid fa-file-pdf"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Latest CV / Resume</h4>
                    <p class="text-muted small mb-0">Latest CV / Resume (PDF file format). Candidates need to submit a
                        latest and complete CV including all the academic, personal and professional information.</p>
                    <div class="app-req-accent bg-gold"></div>
                </div>
            </div>

            <!-- Req 03 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">03</div>
                        <div class="app-req-icon-circle text-secondary-custom" style="color: var(--secondary-color);">
                            <div class="icon-inner"><i class="fa-solid fa-id-badge"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Passport Sized Photo</h4>
                    <p class="text-muted small mb-0">Passport Sized Photo (JPG or PNG file format). A passport
                        sized/clear photo is needed for the application form.</p>
                    <div class="app-req-accent" style="background-color: var(--secondary-color);"></div>
                </div>
            </div>

            <!-- Req 04 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">04</div>
                        <div class="app-req-icon-circle text-navy">
                            <div class="icon-inner"><i class="fa-solid fa-signature"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Reference Letter(s)</h4>
                    <p class="text-muted small mb-0">Recommenders should provide their impressions of your intellectual
                        ability, research or professional skills, character, past work quality, and potential for future
                        scholarship.</p>
                    <div class="app-req-accent bg-navy"></div>
                </div>
            </div>

            <!-- Req 05 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">05</div>
                        <div class="app-req-icon-circle text-gold">
                            <div class="icon-inner"><i class="fa-solid fa-address-card"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Identification Card</h4>
                    <p class="text-muted small mb-0">Passport copy (image format) or National id card copy (PDF/image
                        format).</p>
                    <div class="app-req-accent bg-gold"></div>
                </div>
            </div>

            <!-- Req 06 -->
            <div class="col-md-6 col-lg-4">
                <div class="app-req-glass-card">
                    <div class="app-req-header">
                        <div class="app-req-num-stroke">06</div>
                        <div class="app-req-icon-circle text-secondary-custom" style="color: var(--secondary-color);">
                            <div class="icon-inner"><i class="fa-solid fa-pen-nib"></i></div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Personal Statement</h4>
                    <p class="text-muted small mb-0">A minimum 500-word statement explaining how the program aligns with
                        your career goals, what you hope to gain from it at this stage, and how you envision your career
                        progressing over the next five years.</p>
                    <div class="app-req-accent" style="background-color: var(--secondary-color);"></div>
                </div>
            </div>

        </div>
    </div>
</section>


@push('js')

    <script>
        

       
        // from second coruse carousel section
        new Swiper(".travel-swiper",{
                   effect:"cube",
                   grabCursor:true,
                   loop:true,
                   speed:1000,
       
                   cubeEffect:{
                       shadow:false,
                       slideShadows:true,
                       shadowOffset:10,
                       shadowScale:0.94,
                   },
       
                   autoplay:{
                       delay:2600,
                       pauseOnMouseEnter:true,
                   }
       
        });

    </script>

@endpush

@endsection
