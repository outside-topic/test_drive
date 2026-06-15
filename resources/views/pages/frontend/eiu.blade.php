@extends('components.layouts.home-layout')

@section('content')

<!-- Affiliation Hero Section -->
<section class="affiliation-hero py-5 text-white position-relative overflow-hidden" style="background-color: #265367;">
    <div class="container py-lg-5 position-relative z-1 text-center">
        <div
            class="badge-premium-modern mb-4 d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 border-white border-opacity-20 text-white">
            <span class="pulse-dot"></span>
            <span class="fw-semibold text-uppercase tracking-wider">Strategic Partnership</span>
        </div>
        <h1 class="display-3 fw-bold mb-3 font-heading">Our Affiliation with EIU Paris</h1>
        <p class="lead opacity-75 mx-auto fs-4" style="max-width: 800px;">
            Excellence in Education Through Strategic Partnership
        </p>
        <p class="lead opacity-75 mx-auto mt-4" style="max-width: 700px;">
            We are proud to be affiliated with the prestigious European International University (EIU) Paris, bringing
            world-class education to our learners.
        </p>
    </div>
    <div class="hero-shape-1 position-absolute opacity-10"></div>
    <div class="hero-shape-2 position-absolute opacity-10"></div>
</section>

<!-- EIU Intro Section -->
<section class="eiu-intro py-5 bg-white">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center order-lg-last">
                <div class="eiu-logo-card p-4 rounded-4 shadow-sm border bg-light">
                    <img src={{ asset("/frontend/images/EIU-Logo.webp") }} alt="EIU Paris Logo" class="img-fluid" style="max-height: 200px;">
                    <h4 class="fw-bold text-navy mt-4 font-heading">European International University - Paris</h4>
                </div>
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold text-navy mb-4 font-heading">Authorised Private Higher Education</h2>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">
                    A private higher education establishment authorized by the French Ministry of National Education,
                    Higher Education, Research, and Innovation, in accordance to and in compliance with the French
                    Education Act: Code de l’Education Articles L 444-1 to 444-11 and R 444-1 to 444-28.
                </p>
                <p class="text-muted fs-5 mb-0" style="line-height: 1.8;">
                    Our partnership with EIU Paris ensures that our students receive internationally recognized
                    qualifications and access to world-class educational resources.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- QS Rating Section -->
<section class="qs-rating py-5 bg-light">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                    <span class="fw-semibold text-uppercase tracking-wider">QS Star Rating</span>
                </div>
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">5-Star Excellence</h2>
                <p class="text-muted fs-5 mb-4" style="line-height: 1.7;">
                    We are proud to announce that after a rigorous independent data collection and analysis of
                    performance metrics set out in the QS Stars™ methodology, EIU has been rated <strong>5 STAR in
                        Teaching and Online Learning</strong> by QS Intelligence Unit.
                </p>
                <p class="text-muted fs-5 mb-0">
                    A system which evaluates universities across a wide range of important performance indicators as set
                    against pre-established international standards.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border text-center h-100 d-flex align-items-center justify-content-center">
                            <img src={{ asset("/frontend/images/qs-rating-1.webp") }} alt="QS Stars Log 1" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border text-center h-100 d-flex align-items-center justify-content-center">
                            <img src={{ asset("/frontend/images/qs-rating-2.webp") }} alt="QS Stars Logo 2" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Business School Rankings Section -->
<section class="rankings-section py-5 bg-white overflow-hidden">
    <div class="container py-lg-4">
        <div class="d-flex justify-content-center">
            <img src={{ asset("/frontend/images/eiu-rank50.png") }} class="ranking-img mx-auto">
        </div>
        <div class="text-center mb-5 mx-auto" style="max-width: 800px;">
            <h2 class="fw-bold text-navy display-5 mb-3 font-heading">CEOWORLD Magazine Rankings</h2>
            <p class="text-muted fs-5">Consistently recognized among the world's best business schools</p>
        </div>

        <div class="ranking-timeline row g-4 justify-content-center">

            <!-- 2025 -->
            <div class="col-lg-4">
                <div class="ranking-card h-100 p-4 rounded-4 text-center border-top border-4 border-accent shadow-sm position-relative active-ranking" style="background: rgba(39, 81, 96, 0.02);">
                    <div class="ranking-year fw-bold display-4 text-navy opacity-10 position-absolute top-0 start-50 translate-middle-x mt-2">
                        2025</div>
                    
                    <div class="ranking-icon mb-3 mt-4">
                        <i class="fa-solid fa-trophy fs-1 text-navy"></i>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Ranked #50</h4>
                    <p class="text-muted mb-0">The EUROPEAN INTERNATIONAL UNIVERSITY is ranked #50 WORLD'S BEST BUSINESS SCHOOLS FOR 2025 by CEOWORLD Magazine.</p>
                </div>
            </div>

            <!-- 2024 -->
            <div class="col-lg-4">
                <div class="ranking-card h-100 p-4 rounded-4 text-center border-top border-4 border-accent shadow-sm position-relative">
                    <div
                        class="ranking-year fw-bold display-4 text-navy opacity-10 position-absolute top-0 start-50 translate-middle-x mt-2">
                        2024</div>
                    <div class="ranking-icon mb-3 mt-4">
                        <i class="fa-solid fa-award fs-1 text-gold"></i>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Ranked #51</h4>
                    <p class="text-muted mb-0">The EUROPEAN INTERNATIONAL UNIVERSITY is ranked #51 WORLD'S BEST BUSINESS
                        SCHOOLS FOR 2024 by CEOWORLD Magazine.</p>
                </div>
            </div>
            <!-- 2023 -->
            <div class="col-lg-4">
                <div class="ranking-card h-100 p-4 rounded-4 text-center border-top border-4 border-navy shadow-sm position-relative">
                    <div
                        class="ranking-year fw-bold display-4 text-navy opacity-10 position-absolute top-0 start-50 translate-middle-x mt-2">
                        2023</div>
                    <div class="ranking-icon mb-3 mt-4">
                        <i class="fa-solid fa-award fs-1 text-gold"></i>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Ranked #55</h4>
                    <p class="text-muted mb-0">Ranked #55 WORLD'S BEST BUSINESS SCHOOL for 2023, alongside with MIT,
                        Harvard, INSEAD, Wharton and London Business School.</p>
                </div>
            </div>
            <!-- 2022 -->
            <div class="col-lg-4">
                <div
                    class="ranking-card h-100 p-4 rounded-4 text-center border-top border-4 border-accent shadow-sm position-relative">
                    <div class="ranking-year fw-bold display-4 text-navy opacity-10 position-absolute top-0 start-50 translate-middle-x mt-2">
                        2022</div>
                    <div class="ranking-icon mb-3 mt-4">
                        <i class="fa-solid fa-medal fs-1 text-gold"></i>
                    </div>
                    <h4 class="fw-bold text-navy mb-3">Ranked #65</h4>
                    <p class="text-muted mb-0">The EUROPEAN INTERNATIONAL UNIVERSITY is ranked #65 WORLD'S BEST BUSINESS
                        SCHOOLS FOR 2022 by CEOWORLD Magazine.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- International Accreditation Section -->
<section class="accreditation-section py-5 bg-navy text-white">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 text-center">
                <div class="bg-white p-4 d-inline-block" style="width: 250px; height: 250px;">
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                        <img src={{ asset("/frontend/images/premier-accr.webp") }} alt="ASIC Accreditation" class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <h2 class="fw-bold text-navy display-5 mb-4 font-heading">ASIC International Accreditation</h2>
                <p class="fs-6 text-muted mb-4" style="line-height: 1.8; text-align: justify;">
                    "European International University is accredited by Accreditation Service for International Schools,
                    Colleges and Universities (ASIC). The University has earned Premier status with ASIC for its
                    commendable areas of operation. ASIC accreditation helps students and parents make a more informed
                    choice and will also help a school, college, university, training provider or distance education
                    provider, demonstrate to the international student body that they are a high-quality institution."
                </p>
                <p class="fs-6 text-muted" style="line-height: 1.7; text-align: justify;">
                    ASIC is recognized by UKVI in UK, is a member of the CHEA International Quality Group (CIQG) in USA
                    and is listed in their International Directory, is a member of the BQF (British Quality Foundation),
                    are affiliates of ENQA (European Network for Quality Assurance) and are institutional members of
                    EDEN (European Distance and E-Learning Network).
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Professional Memberships Section -->
<section class="memberships-section py-5 bg-white">
    <div class="container py-lg-4 text-center">
        <h2 class="fw-bold text-navy display-5 mb-5 font-heading">Professional Memberships</h2>

        <div class="d-flex justify-content-center">
            <img src={{ asset("/frontend/images/acbsp.webp") }} alt="ACBSP" class="img-fluid mb-5">
        </div>

        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-5 justify-content-center">
            <!-- ACBSP -->
            <div class="col">
                <div class="membership-card p-3 rounded-4 bg-white shadow-sm border h-100 transition-all hover-lift">
                    <h6 class="fw-bold text-navy font-sm mb-3">ACBSP</h6>
                    <div class="membership-logo d-flex align-items-center justify-content-center">
                        <p class="text-muted mb-0">Accreditation Council for Business Schools and Programs</p>
                    </div>
                </div>
            </div>
            <!-- BGA -->
            <div class="col">
                <div class="membership-card p-3 rounded-4 bg-white shadow-sm border h-100 transition-all hover-lift">
                    <h6 class="fw-bold text-navy font-sm mb-3">BGA</h6>
                    <div class="membership-logo d-flex align-items-center justify-content-center">
                        <p class="text-muted mb-0">Business Graduates Association</p>
                    </div>
                </div>
            </div>
            <!-- ATHEA -->
            <div class="col">
                <div class="membership-card p-3 rounded-4 bg-white shadow-sm border h-100 transition-all hover-lift">
                    <h6 class="fw-bold text-navy font-sm mb-3">ATHEA</h6>
                    <div class="membership-logo d-flex align-items-center justify-content-center">
                        <p class="text-muted mb-0">Association for Transnational Higher Education Accreditation</p>
                    </div>
                </div>
            </div>
            <!-- ECBE -->
            <div class="col">
                <div class="membership-card p-3 rounded-4 bg-white shadow-sm border h-100 transition-all hover-lift">
                    <h6 class="fw-bold text-navy font-sm mb-3">ECBE</h6>
                    <div class="membership-logo d-flex align-items-center justify-content-center">
                        <p class="text-muted mb-0">European Council for Business Education</p>
                    </div>
                </div>
            </div>
            <!-- Cambridge -->
            <div class="col">
                <div class="membership-card p-3 rounded-4 bg-white shadow-sm border h-100 transition-all hover-lift">
                    <h6 class="fw-bold text-navy font-sm mb-3">Cambridge Int'l Academics</h6>
                    <div class="membership-logo d-flex align-items-center justify-content-center">
                        <p class="text-muted mb-0">Cambridge International Academics</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
