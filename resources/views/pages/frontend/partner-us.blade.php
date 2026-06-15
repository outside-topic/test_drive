@extends('components.layouts.home-layout')

@push('css')
    <style>
        .cta-title {
            color: var(--white);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
        }
        .cta-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.15rem;
            max-width: 700px;
            margin: 0 auto 35px auto;
        }
        .btn-cta-submit {
            background-color: var(--accent-color);
            border: 2px solid var(--accent-color);
            color: #275160;
            font-weight: 700;
            font-size: 1.05rem;
            padding: 14px 35px;
            border-radius: 8px;
            transition: var(--transition);
            font-family: var(--font-heading);
        }
        .btn-cta-submit:hover,
        .btn-cta-submit:focus {
            background-color: #fff;
            border-color: #fff;
            color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* --- Partner Form Section --- */
        .form-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 45px;
            position: relative;
            overflow: hidden;
        }
        
        /* Form Wizard Progress */
        .form-progress-wrapper {
            margin-bottom: 40px;
        }
        .form-progress-bar-container {
            height: 6px;
            background-color: #e9ecef;
            border-radius: 10px;
            position: relative;
            margin-bottom: 20px;
        }
        .form-progress-bar {
            height: 100%;
            width: 50%;
            background-color: var(--primary-color);
            border-radius: 10px;
            transition: width 0.4s ease-in-out;
        }
        .form-step-indicators {
            display: flex;
            justify-content: space-between;
            position: relative;
        }
        .form-step-node {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
        }
        .node-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #6c757d;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            border: 3px solid var(--white);
            transition: var(--transition);
            box-shadow: 0 0 0 1px #e9ecef;
        }
        .form-step-node.active .node-circle {
            background-color: var(--primary-color);
            color: var(--white);
            box-shadow: 0 0 0 3px rgba(39, 81, 96, 0.2);
        }
        .form-step-node.completed .node-circle {
            background-color: var(--secondary-color);
            color: var(--white);
            box-shadow: 0 0 0 3px rgba(133, 35, 65, 0.2);
        }
        .node-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #6c757d;
            margin-top: 8px;
            font-family: var(--font-heading);
            transition: var(--transition);
        }
        .form-step-node.active .node-label {
            color: var(--primary-color);
        }
        .form-step-node.completed .node-label {
            color: var(--secondary-color);
        }

        /* Input Controls styling */
        .form-control, .form-select {
            border: 1.5px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.95rem;
            color: var(--text-color);
            transition: var(--transition);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(39, 81, 96, 0.15);
            outline: none;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        
        /* Floating Labels custom override */
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select ~ label {
            color: var(--primary-color);
            font-weight: 600;
            opacity: 0.85;
        }

        .required-star {
            color: var(--secondary-color);
            font-weight: bold;
            margin-left: 2px;
        }

        /* Success State View */
        .success-state {
            text-align: center;
            padding: 30px 10px;
        }
        .success-icon-wrapper {
            width: 80px;
            height: 80px;
            background-color: rgba(39, 81, 96, 0.08);
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 25px auto;
            box-shadow: 0 10px 20px rgba(39, 81, 96, 0.15);
            animation: scaleIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .success-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 12px;
        }
        .success-desc {
            color: #666;
            font-size: 1rem;
            max-width: 500px;
            margin: 0 auto 30px auto;
        }

        /* Animations */
        @keyframes scaleIn {
            0% { transform: scale(0.3); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) both;
        }
        @keyframes fadeInUp {
            0% {
                transform: translateY(20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .marquee_slider{
            --ptb: 40px;
            margin-top: 40px;
            /* background-color: #222; */
            padding-top: var(--ptb);
            padding-bottom: var(--ptb);
            margin-bottom: 50px;
        }

        .marquee_slider.v1{
            position: relative;
            z-index: 22;
        }

        .marquee_slider .logo-img{
            height: 100px;
        }

        .marquee_slider .logo-img img{
            height: 100%;
        }

        .swiper-wrapper{
            -webkit-transition-timing-function:linear!important; /* this is the key for continous slide */ 
            transition-timing-function:linear!important; 
        }

        .swiper-slide {
            width: 200px;
            height: 200px;
            text-align: center;
            font-size: 33px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 0 50px;
        }

    </style>
@endpush

@section('content')

    <!-- ================================================================= -->
    <!-- 1. HERO / INTRODUCTION SECTION                                    -->
    <!-- ================================================================= -->
    <section class="hs-hero section-padding">
        <div class="container position-relative">
            <div class="row align-items-center justify-content-center text-center">
                <div class="col-lg-10">
                    <span class="hero-badge mb-3 text-uppercase"><i class="fa-solid fa-graduation-cap me-2"></i>World Academy</span>
                    <h1 class="display-3 fw-bold mb-3 text-dark">Partner With World Academy</h1>
                    <p class="lead text-uppercase tracking-wider fw-bold mb-4" style="color: var(--secondary-color); font-size: 1.1rem; letter-spacing: 1.5px;">
                        Co-Creating the Future of Global Education & Career Pathways
                    </p>
                    <div class="row justify-content-center mb-5">
                        <div class="col-md-10">
                            <p class="text-muted fs-5 leading-relaxed">
                                At World Academy, we believe that strong partnerships are the foundation for innovation and growth in education. By collaborating with organizations, academic institutions, and industry leaders, we aim to create impactful opportunities that shape the future of global education and professional development.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="#partnership-form" class="btn btn-primary-custom px-4 py-3"><i class="fa-solid fa-handshake me-2"></i>Become a Partner</a>
                        <a href="#why-partner" class="btn btn-outline-custom px-4 py-3">Explore Benefits</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ================================================================= -->
    <!-- 2. WHY PARTNER WITH US SECTION                                    -->
    <!-- ================================================================= -->
    <section id="why-partner" class="bg-light-section section-padding">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <span class="section-tagline">Collaboration Value</span>
                    <h2 class="section-title">Why Partner With Us?</h2>
                    <p class="text-muted fs-5 mt-2">
                        Forge meaningful alliances that extend educational reach, bridge skill gaps, and fuel innovative discoveries.
                    </p>
                </div>
            </div>

            <!-- Benefit Cards Grid (3 + 2 layout for visual balance) -->
            <div class="row g-4 justify-content-center">
                <!-- Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-earth-americas"></i>
                        </div>
                        <h3 class="benefit-title">Global Academic Reach</h3>
                        <p class="benefit-text">
                            Broaden your institutional presence. Connect directly with a diverse pool of students, researchers, and universities globally to amplify learning outcomes and drive cross-border cooperation.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <h3 class="benefit-title">Industry Collaboration</h3>
                        <p class="benefit-text">
                            Bridge classroom curriculum with real-world requirements. We cultivate pathways for student internships, joint corporate research, and targeted skill development to build career pipelines.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <h3 class="benefit-title">Innovation in Education</h3>
                        <p class="benefit-text">
                            Deploy state-of-the-art educational tech, blended classrooms, and hybrid methodologies. We leverage research insights to enhance curriculum delivery and maximize engagement.
                        </p>
                    </div>
                </div>

                <!-- Row 2: Centered layout -->
                <!-- Card 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <h3 class="benefit-title">Strong Institutional Network</h3>
                        <p class="benefit-text">
                            Gain access to a vetted ecosystem of corporate sponsors, academic research networks, and governmental panels focused on developing sustainable education programs.
                        </p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h3 class="benefit-title">Career & Skill Impact</h3>
                        <p class="benefit-text">
                            Deliver targeted micro-credentials, executive leadership courses, and certificate programs to create immediate, measurable employment impacts and support lifelong learning.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <h3 class="benefit-title">Affordability</h3>
                        <p class="benefit-text">
                            We are committed to making education accessible to all by offering affordable programs, ensuring that cost is never a barrier to learning and growth.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-rocket"></i>
                        </div>
                        <h3 class="benefit-title">Great Career Outcomes</h3>
                        <p class="benefit-text">
                            Education at Birchwood University has limitless possibilities. The courses allow students to learn beyond the classroom.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <h3 class="benefit-title">Making Learners Career-Ready</h3>
                        <p class="benefit-text">
                            Providing industry-level experience to learners to strengthen their situation in the job market and climb the professional success ladder.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <h3 class="benefit-title">Knowledge Base</h3>
                        <p class="benefit-text">
                            The course curriculum is divided into smaller units. Students have to appear for the evaluation after completion of each unit.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-cogs"></i>
                        </div>
                        <h3 class="benefit-title">Practical Approach</h3>
                        <p class="benefit-text">
                            Students use customized software tools to assume real business scenarios, allowing them to make strategic decisions.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrapper">
                            <i class="fa-solid fa-seedling"></i>
                        </div>
                        <h3 class="benefit-title">Holistic Student Development</h3>
                        <p class="benefit-text">
                            Birchwood University aims to rebuild an academically focused education system to support holistic student development.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ================================================================= -->
    <!-- 3. WHAT SETS US APART SECTION                                     -->
    <!-- ================================================================= -->
    <section class="bg-white-section section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Text Block -->
                <div class="col-lg-6">
                    <span class="section-tagline text-start">Our Identity</span>
                    <h2 class="section-title left-aligned">What Sets Us Apart</h2>
                    <p class="text-muted fs-5 mb-4">
                        We don’t just establish agreements; we build active, high-impact ecosystems backed by continuous technological support and validated pedagogical structures.
                    </p>

                    <ul class="apart-feature-list">
                        <li class="apart-feature-item">
                            <div class="apart-feature-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h4 class="apart-feature-title">Verified Academic Integrity</h4>
                                <p class="apart-feature-desc">All program modules are co-designed and audited alongside accredited global universities to uphold international educational compliance standards.</p>
                            </div>
                        </li>
                        <li class="apart-feature-item">
                            <div class="apart-feature-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div>
                                <h4 class="apart-feature-title">Data-Driven Impact Analysis</h4>
                                <p class="apart-feature-desc">Get access to custom-built dashboard systems showing enrollment patterns, progress markers, and placement indices to track exact ROI.</p>
                            </div>
                        </li>
                        <li class="apart-feature-item">
                            <div class="apart-feature-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>
                            <div>
                                <h4 class="apart-feature-title">Agile Curriculum Tailoring</h4>
                                <p class="apart-feature-desc">We dynamically edit and structure program templates to quickly reflect fast-changing regulatory requirements or industry demands.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Visual Block -->
                <div class="col-lg-6">
                    <div class="visual-card-wrapper">
                        <!-- Generative Image placeholder linked correctly -->
                        <img src="{{ asset('images/academic_collaboration.png') }}" alt="Global Academic Collaboration" class="visual-img">
                        <div class="visual-overlay-badge d-none d-md-flex">
                            <div class="visual-overlay-icon">
                                <i class="fa-solid fa-award"></i>
                            </div>
                            <div class="visual-overlay-text">
                                ISO Accredited<br><span style="font-weight: 500; font-size: 0.8rem; color: #666;">Global Standards</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section>
        <div class="container-fluid">
            <div class="swiper marquee_slider v1">
                <div class="swiper-wrapper marquee_track">

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/AAA.png') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/shrm-01.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/atd.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/nhrca logo.jpeg') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/nqual.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/profqual.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img p-2">
                        <img src="{{ asset('frontend/images/cambridge-academy.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/AAA.png') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/shrm-01.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/atd.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/nhrca logo.jpeg') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/nqual.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img">
                        <img src="{{ asset('frontend/images/profqual.webp') }}" alt="">
                    </div>

                    <div class="swiper-slide logo-img p-2">
                        <img src="{{ asset('frontend/images/cambridge-academy.webp') }}" alt="">
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================= -->
    <!-- 4. LET'S PARTNER FOR SUCCESS SECTION                              -->
    <!-- ================================================================= -->
    <section class="bg-light-section pb-5 pt-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <div class="hs-cta-banner text-center shadow-lg">
                        <span class="text-uppercase tracking-wider fw-bold text-white mb-2 d-inline-block" style="font-size: 0.85rem; letter-spacing: 2px; opacity: 0.9;">Start Your Journey</span>
                        <h2 class="cta-title">Let’s Partner for Success</h2>
                        <p class="cta-subtitle">
                            Ready to expand your institutional footprint, enhance academic outcomes, and co-create educational solutions that empower global learners? Let's unite to build a brighter future together.
                        </p>
                        <a href="#partnership-form" class="btn btn-cta-submit"><i class="fa-solid fa-paper-plane me-2"></i>Start Partnership Application</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ================================================================= -->
    <!-- 5. PARTNER APPLICATION FORM (TWO-PART WIZARD FORM)               -->
    <!-- ================================================================= -->
    <section id="partnership-form" class="bg-white-section section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <span class="section-tagline">Join Our Ecosystem</span>
                        <h2 class="section-title">Partnership Application Form</h2>
                        <p class="text-muted fs-6 mt-1">Please provide representative details and your institutional profile below to submit a formal request.</p>
                    </div>

                    <!-- Modern Wizard Card -->
                    <div class="form-card">
                            <!-- Form Wizard Progress Bar & Node Indicators -->
                            <div class="form-progress-wrapper">
                                <div class="form-progress-bar-container">
                                    <div class="form-progress-bar" id="step-progress-bar"></div>
                                </div>
                                <div class="form-step-indicators">
                                    <div class="form-step-node active" id="node-1">
                                        <div class="node-circle">1</div>
                                        <span class="node-label">Representative Info</span>
                                    </div>
                                    <div class="form-step-node" id="node-2">
                                        <div class="node-circle">2</div>
                                        <span class="node-label">Company Details</span>
                                    </div>
                                </div>
                            </div>

                                                 
                            <!-- Main Multi-step Form -->
                            <form id="multi-step-form" class="needs-validation" novalidate method="POST" action="/partner-application">
                                
                                <!-- ========================================= -->
                                <!-- STEP 1: REPRESENTATIVE DETAILS            -->
                                <!-- ========================================= -->
                                <div class="form-step fade-in-up" id="step-1-content">
                                    <h4 class="mb-4 text-dark fs-5 border-bottom pb-2"><i class="fa-solid fa-user-tie me-2 text-primary"></i>Part 1: Representative Information</h4>
                                    
                                    <div class="row g-3">
                                        <!-- Full Name -->
                                        <div class="col-12">
                                            <label for="fullname" class="form-label">Full Name<span class="required-star">*</span></label>
                                            <input type="text" name="fullname" class="form-control" id="fullname" placeholder="John" required>
                                            <div class="invalid-feedback">Fullname name is required.</div>
                                        </div>
                                        
            
                                        
                                        <!-- Email Address -->
                                        <div class="col-md-12">
                                            <label for="email" class="form-label">Email Address<span class="required-star">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                                <input type="email" name="email" class="form-control" id="email" placeholder="john.doe@organization.com" required>
                                                <div class="invalid-feedback">Please enter a valid corporate email.</div>
                                            </div>
                                        </div>

                                        <!-- Phone Number -->
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Phone Number<span class="required-star">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                                <input name="phone" type="tel" class="form-control" id="phone" placeholder="+1 (555) 123-4567" required>
                                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                                            </div>
                                        </div>

                                        <!-- Country -->
                                        <div class="col-md-6">
                                            <label for="country" class="form-label">Country<span class="required-star">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-solid fa-globe"></i></span>
                                                <input type="text" name="country" class="form-control" name="country" id="country" placeholder="Country Name" required>
                                                <div class="invalid-feedback">Please enter country name.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step 1 Navigation -->
                                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                                        <button type="button" class="btn btn-primary-custom" id="btn-next">
                                            Continue to Company Info <i class="fa-solid fa-arrow-right ms-2"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- ========================================= -->
                                <!-- STEP 2: COMPANY / INSTITUTION DETAILS     -->
                                <!-- ========================================= -->
                                <div class="form-step fade-in-up d-none" id="step-2-content">
                                    <h4 class="mb-4 text-dark fs-5 border-bottom pb-2"><i class="fa-solid fa-building-columns me-2 text-primary"></i>Part 2: Company Information</h4>
                                    
                                    <div class="row g-3">
                                        <!-- Company Name -->
                                        <div class="col-md-6">
                                            <label for="company-name" class="form-label">organization Name<span class="required-star">*</span></label>
                                            <input type="text" name="organization" class="form-control" id="organization" placeholder="Global Tech University" required>
                                            <div class="invalid-feedback">Institution or Company name is required.</div>
                                        </div>

                                        <!-- Type of Business -->
                                        <div class="col-md-6">
                                            <label for="business-type" class="form-label">Type of Business<span class="required-star">*</span></label>
                                            <input type="text" name="business_type" class="form-control" id="business-type" placeholder="Academic Institution" required>
                                            <div class="invalid-feedback">Please provide type of business.</div>
                                        </div>

                                        <!-- Address -->
                                        <div class="col-md-12">
                                            <label for="address" class="form-label">Address<span class="required-star">*</span></label>
                                            <input type="text" name="address" class="form-control" id="address" placeholder="123 Science Center Dr, Suite 500" required>
                                            <div class="invalid-feedback">Please enter the registered business address.</div>
                                        </div>

                                        <!-- Website -->
                                        <div class="col-md-12">
                                            <label for="website" class="form-label">Website URL<span class="required-star">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-solid fa-globe"></i></span>
                                                <input type="url" name="website" class="form-control" id="website" placeholder="https://www.example.com" required>
                                                <div class="invalid-feedback">Please enter a valid website URL (starting with http:// or https://).</div>
                                            </div>
                                        </div>

                                        <!-- Rationale for Partnership -->
                                        <div class="col-md-12">
                                            <label for="why-partner-text" class="form-label">Why do you want to partner with us?<span class="required-star">*</span></label>
                                            <textarea name="partnership_reason" class="form-control" id="why-partner-text" rows="4" placeholder="Describe your collaboration objectives, alignment with our goals, and the potential impact of this alliance..." required></textarea>
                                            <div class="invalid-feedback">Please outline your objectives for partnering.</div>
                                        </div>
                                    </div>

                                    <!-- Step 2 Navigation -->
                                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                        <button type="button" class="btn btn-link-custom" id="btn-back">
                                            <i class="fa-solid fa-arrow-left me-2"></i> Back to Personal Info
                                        </button>
                                        <button type="submit" class="btn btn-secondary-custom" id="btn-submit">
                                            Submit Partnership Request <i class="fa-solid fa-paper-plane ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        



                    </div>
                </div>
            </div>
        </div>
    </section>


    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const step1Content = document.getElementById('step-1-content');
                const step2Content = document.getElementById('step-2-content');
                const successContent = document.getElementById('form-success-content');
                const progressBar = document.getElementById('step-progress-bar');
                
                const node1 = document.getElementById('node-1');
                const node2 = document.getElementById('node-2');
                
                const btnNext = document.getElementById('btn-next');
                const btnBack = document.getElementById('btn-back');
                const btnReset = document.getElementById('btn-reset');
                
                const form = document.getElementById('multi-step-form');

                // --- Elements for Success summary display ---
                const firstInput = document.getElementById('first-name');
                const lastInput = document.getElementById('last-name');
                const emailInput = document.getElementById('email');
                const orgInput = document.getElementById('company-name');
                
                // Helper function to check if form fields in a specific container are valid
                function validateStep(container) {
                    const inputs = container.querySelectorAll('input, select, textarea');
                    let allValid = true;
                    
                    inputs.forEach(input => {
                        if (!input.checkValidity()) {
                            allValid = false;
                            input.classList.add('is-invalid');
                        } else {
                            input.classList.remove('is-invalid');
                            input.classList.add('is-valid');
                        }
                    });
                    
                    return allValid;
                }

                // Real-time error removal when user inputs text
                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.addEventListener('input', () => {
                        if (input.checkValidity()) {
                            input.classList.remove('is-invalid');
                            input.classList.add('is-valid');
                        }
                    });
                    input.addEventListener('change', () => {
                        if (input.checkValidity()) {
                            input.classList.remove('is-invalid');
                            input.classList.add('is-valid');
                        }
                    });
                });

                // Transition: Go to Step 2
                btnNext.addEventListener('click', () => {
                    if (validateStep(step1Content)) {
                        step1Content.classList.add('d-none');
                        step2Content.classList.remove('d-none');
                        
                        // Update wizard layout node states
                        node1.classList.remove('active');
                        node1.classList.add('completed');
                        node2.classList.add('active');
                        
                        progressBar.style.width = '100%';
                        window.location.hash = '#partnership-form'; // Keep form centered on screen
                    }
                });

                // Transition: Back to Step 1
                btnBack.addEventListener('click', () => {
                    step2Content.classList.add('d-none');
                    step1Content.classList.remove('d-none');
                    
                    // Update wizard states
                    node2.classList.remove('active');
                    node1.classList.remove('completed');
                    node1.classList.add('active');
                    
                    progressBar.style.width = '50%';
                });

                

                // Reset Form Wizard
                // btnReset.addEventListener('click', () => {
                //     form.reset();
                    
                //     form.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                //         el.classList.remove('is-valid', 'is-invalid');
                //     });
                    
                //     successContent.classList.add('d-none');
                //     form.classList.remove('d-none');
                    
                //     const progressWrapper = document.querySelector('.form-progress-wrapper');
                //     progressWrapper.classList.remove('d-none');
                    
                //     // Set back to step 1
                //     step2Content.classList.add('d-none');
                //     step1Content.classList.remove('d-none');
                    
                //     node1.classList.remove('completed');
                //     node1.classList.add('active');
                //     node2.classList.remove('active', 'completed');
                    
                //     progressBar.style.width = '50%';

                //     window.location.reload()
                // });
                
            });

            const swiper = new Swiper(".marquee_slider", {
                spaceBetween: 0,
                centeredSlides: true,
                speed: 2000, // smoother marquee feel
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false, // allows autoplay to continue after hover
                },
                loop: true,
                slidesPerView: 'auto',
                allowTouchMove: false,
            });
        </script>
    @endpush

@endsection