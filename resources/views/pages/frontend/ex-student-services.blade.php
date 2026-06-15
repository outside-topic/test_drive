@extends('components.layouts.home-layout')

@section('content')

<!-- ======================== HERO ======================== -->
<section class="ss-hero" id="ss-top">
    <div class="ss-hero-dots"></div>
    <div class="ss-hero-orb ss-o1"></div>
    <div class="ss-hero-orb ss-o2"></div>
    <div class="ss-hero-orb ss-o3"></div>
    <div class="ss-hero-orb ss-o4"></div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- Left -->
            <div class="col-lg-6">
                <div class="ss-hero-inner">
                    <div class="ss-hero-chip"><span class="ss-dot"></span> Existing Students</div>
                    <h1 class="ss-hero-h1">Student<br><em>Support Services</em></h1>
                    <p class="ss-hero-desc">World Academy is committed to providing high-quality, personalised support services tailored to meet the unique needs of our online student body — guiding you from enrollment to graduation and beyond.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#ss-advising" class="ss-btn-pri"><i class="fa-solid fa-user-graduate"></i> Academic Advising</a>
                        <a href="#ss-tech" class="ss-btn-sec"><i class="fa-solid fa-headset"></i> Tech Support</a>
                    </div>
                </div>
            </div>

            <!-- Right: icon cluster -->
            <div class="col-lg-5 offset-lg-1">
                <div class="ss-hero-vis ss-reveal-r">
                    <div class="ss-icon-cluster">
                        <div class="ss-cluster-card">
                            <div class="ss-cc-icon ss-cci-teal"><i class="fa-solid fa-user-tie"></i></div>
                            <h6>Academic Advising</h6>
                            <p>Dedicated advisor from day one</p>
                        </div>
                        <div class="ss-cluster-card">
                            <div class="ss-cc-icon ss-cci-rose"><i class="fa-solid fa-heart-pulse"></i></div>
                            <h6>Counseling</h6>
                            <p>Full journey academic support</p>
                        </div>
                        <div class="ss-cluster-card">
                            <div class="ss-cc-icon ss-cci-indigo"><i class="fa-solid fa-book-open-reader"></i></div>
                            <h6>E-Library</h6>
                            <p>Journals, databases &amp; e-books</p>
                        </div>
                        <div class="ss-cluster-card">
                            <div class="ss-cc-icon ss-cci-green"><i class="fa-solid fa-laptop-code"></i></div>
                            <h6>Tech Support</h6>
                            <p>24/7 helpdesk &amp; ticketing</p>
                        </div>
                        <div class="ss-cluster-card ss-cc-wide">
                            <div class="d-flex align-items-center gap-3">
                                <div class="ss-cc-icon ss-cci-amber mb-0" style="margin-bottom:0!important"><i class="fa-solid fa-briefcase"></i></div>
                                <div>
                                    <h6 style="margin-bottom:2px">Career Services</h6>
                                    <p>Professional development &amp; career guidance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<div class="ss-bc">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center align-items-center">
                <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house fa-xs me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item active" aria-current="page">Student Services</li>
            </ol>
        </nav>
    </div>
</div>


<!-- ======================== INTRO / QUICK NAV ======================== -->
<section class="ss-sec ss-intro-sec" id="ss-overview">
    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-lg-8 ss-reveal">
                <div class="ss-eyebrow"><i class="fa-solid fa-star fa-xs"></i> Our Commitment</div>
                <h2 class="ss-sec-title">Supporting Every Step of<br><span>Your Academic Journey</span></h2>
                <p class="ss-intro-lead">World Academy is committed to providing high-quality support services tailored to meet the unique needs of our online student body. These services ensure that students are guided throughout their academic journey and are equipped with the necessary tools and resources to succeed in their educational and professional goals.</p>
                <!-- Quick Nav -->
                <div class="ss-quick-nav">
                    <a href="#ss-advising" class="ss-qn-pill"><i class="fa-solid fa-user-tie"></i> Academic Advising</a>
                    <a href="#ss-counseling" class="ss-qn-pill"><i class="fa-solid fa-heart-pulse"></i> Counseling</a>
                    <a href="#ss-elibrary" class="ss-qn-pill"><i class="fa-solid fa-book-open-reader"></i> E-Library</a>
                    <a href="#ss-tech" class="ss-qn-pill"><i class="fa-solid fa-laptop-code"></i> Tech Support</a>
                </div>
            </div>
            <div class="col-lg-4 ss-reveal-r">
                <div style="background:linear-gradient(135deg,rgba(39,81,96,.06),rgba(39,81,96,.02));border:1px solid rgba(39,81,96,.1);border-radius:var(--ss-rad-xl);padding:2rem;text-align:center;">
                    <i class="fa-solid fa-circle-check fa-2x mb-3" style="color:var(--ss-pri)"></i>
                    <h5 style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1rem;color:#1a2d3a;margin:0 0 .5rem">Primary Support Areas</h5>
                    <p style="font-size:.85rem;color:var(--ss-muted);margin:0 0 1.25rem;line-height:1.7">Five dedicated service pillars to ensure your academic and professional success.</p>
                    <div style="display:flex;flex-direction:column;gap:.5rem;text-align:left;">
                        <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;color:#445;font-weight:500;"><i class="fa-solid fa-chevron-right fa-xs" style="color:var(--ss-pri)"></i> Academic Advising</div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;color:#445;font-weight:500;"><i class="fa-solid fa-chevron-right fa-xs" style="color:var(--ss-csl)"></i> Academic Counseling</div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;color:#445;font-weight:500;"><i class="fa-solid fa-chevron-right fa-xs" style="color:var(--ss-lib)"></i> E-Library &amp; Research</div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;color:#445;font-weight:500;"><i class="fa-solid fa-chevron-right fa-xs" style="color:var(--ss-tech)"></i> Online Technical Assistance</div>
                        <div style="display:flex;align-items:center;gap:10px;font-size:.85rem;color:#445;font-weight:500;"><i class="fa-solid fa-chevron-right fa-xs" style="color:var(--ss-car)"></i> Career Services</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5 Pillar cards -->
        <div class="row g-4 mt-2">
            <div class="col-6 col-md-4 col-lg ss-reveal" style="transition-delay:.04s">
                <div class="ss-pillar-card ss-pc-adv">
                    <div class="ss-pillar-icon ss-pi-adv"><i class="fa-solid fa-user-tie"></i></div>
                    <h5>Academic Advising</h5>
                    <p>Dedicated 1-on-1 advisor from enrollment</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ss-reveal" style="transition-delay:.08s">
                <div class="ss-pillar-card ss-pc-csl">
                    <div class="ss-pillar-icon ss-pi-csl"><i class="fa-solid fa-heart-pulse"></i></div>
                    <h5>Counseling</h5>
                    <p>Full-journey academic &amp; personal support</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ss-reveal" style="transition-delay:.12s">
                <div class="ss-pillar-card ss-pc-lib">
                    <div class="ss-pillar-icon ss-pi-lib"><i class="fa-solid fa-book-open-reader"></i></div>
                    <h5>E-Library</h5>
                    <p>24/7 journals, databases &amp; e-books</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ss-reveal" style="transition-delay:.16s">
                <div class="ss-pillar-card ss-pc-tch">
                    <div class="ss-pillar-icon ss-pi-tch"><i class="fa-solid fa-laptop-code"></i></div>
                    <h5>Tech Support</h5>
                    <p>24/7 helpdesk, ticketing &amp; LMS help</p>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg ss-reveal" style="transition-delay:.2s">
                <div class="ss-pillar-card ss-pc-car">
                    <div class="ss-pillar-icon ss-pi-car"><i class="fa-solid fa-briefcase"></i></div>
                    <h5>Career Services</h5>
                    <p>Professional growth &amp; career guidance</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== 1. ACADEMIC ADVISING ======================== -->
<section class="ss-service-block ss-svc-tinted" id="ss-advising">
    <div class="container">
        <div class="row g-5 align-items-center">
            <!-- Visual -->
            <div class="col-lg-5 ss-reveal-l">
                <div class="ss-visual-card ss-vc-adv">
                    <div class="ss-vc-bg"></div>
                    <div class="ss-vc-bg-dots"></div>
                    <div class="ss-vc-overlay"></div>
                    <div class="ss-vc-badge"><span class="ss-vcb-dot"></span><span>Available Now</span></div>
                    <div class="ss-vc-content">
                        <div class="ss-vc-icon"><i class="fa-solid fa-user-tie"></i></div>
                        <h4>Your Dedicated Academic Advisor</h4>
                        <p>Assigned upon enrollment — always your first point of contact</p>
                    </div>
                </div>
                <div class="ss-chip-row">
                    <div class="ss-chip"><i class="fa-solid fa-envelope" style="color:var(--ss-adv)"></i> Via Email</div>
                    <div class="ss-chip"><i class="fa-solid fa-phone" style="color:var(--ss-adv)"></i> Via Phone</div>
                    <div class="ss-chip"><i class="fa-solid fa-user-check" style="color:var(--ss-adv)"></i> Personalised</div>
                </div>
            </div>
            <!-- Content -->
            <div class="col-lg-7 ss-reveal-r">
                <div class="ss-svc-label ss-lbl-adv"><i class="fa-solid fa-user-tie fa-xs"></i> Academic Advising</div>
                <h2 class="ss-svc-title">Your Guide Through<br><span class="ss-svc-accent">Every Academic Step</span></h2>
                <p class="ss-svc-lead">Upon enrollment, each student is assigned a dedicated Academic Advisor to assist in achieving educational goals and navigating university requirements. Advisors are available via email and phone, and work proactively to support student success.</p>
                <ul class="ss-feature-list">
                    <li>
                        <i class="fa-solid fa-check ss-fi-adv"></i>
                        Assistance with course selection and registration
                    </li>
                    <li>
                        <i class="fa-solid fa-chart-line ss-fi-adv"></i>
                        Guidance on academic progress and program completion
                    </li>
                    <li>
                        <i class="fa-solid fa-scale-balanced ss-fi-adv"></i>
                        Clarification of university policies and procedures
                    </li>
                    <li>
                        <i class="fa-solid fa-compass ss-fi-adv"></i>
                        Direction on the use of online learning tools and course navigation
                    </li>
                    <li>
                        <i class="fa-solid fa-file-lines ss-fi-adv"></i>
                        Support with administrative forms and documentation
                    </li>
                </ul>
                <div class="ss-callout ss-call-teal">
                    <i class="fa-solid fa-circle-info" style="color:var(--ss-adv)"></i>
                    <p>Academic advising is a <strong>personalised process</strong>. Advisors build a relationship with their assigned students to better understand their goals, experiences, and potential barriers — enhancing outcomes through tailored support.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== 2. ACADEMIC COUNSELING ======================== -->
<section class="ss-service-block ss-svc-light" id="ss-counseling">
    <div class="container">
        <div class="row g-5 align-items-center flex-row-reverse">
            <!-- Visual -->
            <div class="col-lg-5 ss-reveal-r">
                <div class="ss-visual-card ss-vc-csl">
                    <div class="ss-vc-bg"></div>
                    <div class="ss-vc-bg-dots"></div>
                    <div class="ss-vc-overlay"></div>
                    <div class="ss-vc-badge"><span class="ss-vcb-dot"></span><span>Always Available</span></div>
                    <div class="ss-vc-content">
                        <div class="ss-vc-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                        <h4>Academic Counseling</h4>
                        <p>From admissions through program completion — we're with you</p>
                    </div>
                </div>
                <div class="ss-chip-row">
                    <div class="ss-chip"><i class="fa-solid fa-infinity" style="color:var(--ss-csl)"></i> Full Journey</div>
                    <div class="ss-chip"><i class="fa-solid fa-hand-holding-heart" style="color:var(--ss-csl)"></i> Holistic</div>
                    <div class="ss-chip"><i class="fa-solid fa-users" style="color:var(--ss-csl)"></i> Community Referrals</div>
                </div>
            </div>
            <!-- Content -->
            <div class="col-lg-7 ss-reveal-l">
                <div class="ss-svc-label ss-lbl-csl"><i class="fa-solid fa-heart-pulse fa-xs"></i> Academic Counseling</div>
                <h2 class="ss-svc-title">Support That Goes<br><span style="color:var(--ss-csl)">Beyond Academics</span></h2>
                <p class="ss-svc-lead">Academic counseling is available throughout the student's educational journey, beginning with the admissions process and continuing through program completion. Counselors assist with a wide range of needs to ensure student wellbeing and progress.</p>
                <ul class="ss-feature-list">
                    <li>
                        <i class="fa-solid fa-magnifying-glass ss-fi-csl"></i>
                        Identifying and addressing academic challenges early
                    </li>
                    <li>
                        <i class="fa-solid fa-people-arrows ss-fi-csl"></i>
                        Referrals to community-based resources for personal or non-academic needs
                    </li>
                    <li>
                        <i class="fa-solid fa-clock-rotate-left ss-fi-csl"></i>
                        Strategies for time management, study skills, and online learning effectiveness
                    </li>
                    <li>
                        <i class="fa-solid fa-right-from-bracket ss-fi-csl"></i>
                        Navigating leave of absence requests or potential withdrawals
                    </li>
                </ul>
                <div class="ss-callout ss-call-rose">
                    <i class="fa-solid fa-shield-heart"></i>
                    <p>Counseling begins at the <strong>admissions stage</strong> and continues all the way through your final graduation — ensuring you are never left to navigate academic challenges alone.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== 3. E-LIBRARY (dark) ======================== -->
<section class="ss-service-block ss-svc-dark" id="ss-elibrary">
    <div class="ss-hero-dots"></div>
    <div class="container" style="position:relative;z-index:3;">
        <div class="row g-5 align-items-center">
            <!-- Content -->
            <div class="col-lg-7 ss-reveal-l">
                <div class="ss-svc-label ss-lbl-dark"><i class="fa-solid fa-book-open-reader fa-xs"></i> E-Library</div>
                <h2 class="ss-svc-title ss-svc-title-light">Research Resources<br><span class="ss-svc-acc-gold">Available 24/7</span></h2>
                <p class="ss-svc-lead ss-svc-lead-light">All World Academy students have access to a robust online library and research portal, available around the clock through the Learning Management System (Moodle). Our digital resources put the world's knowledge at your fingertips.</p>
                <ul class="ss-feature-list ss-feature-list-light">
                    <li>
                        <i class="fa-solid fa-newspaper ss-fi-lib"></i>
                        Full-text academic journals, articles, and e-books
                    </li>
                    <li>
                        <i class="fa-solid fa-database ss-fi-lib"></i>
                        Research databases and academic search engines
                    </li>
                    <li>
                        <i class="fa-solid fa-quote-right ss-fi-lib"></i>
                        Citation guides and writing resources
                    </li>
                    <li>
                        <i class="fa-solid fa-video ss-fi-lib"></i>
                        Video tutorials and research strategy guides
                    </li>
                    <li>
                        <i class="fa-solid fa-user-graduate ss-fi-lib"></i>
                        Access to librarian support and help with research inquiries
                    </li>
                </ul>
                <div class="ss-callout ss-call-dk-gold">
                    <i class="fa-solid fa-star"></i>
                    <p>The e-library portal is integrated directly into <strong>Moodle (LMS)</strong> — no separate login needed. Access all resources from within your existing student dashboard at any time, day or night.</p>
                </div>
            </div>
            <!-- Visual -->
            <div class="col-lg-5 ss-reveal-r">
                <div class="ss-visual-card ss-vc-lib">
                    <div class="ss-vc-bg"></div>
                    <div class="ss-vc-bg-dots"></div>
                    <div class="ss-vc-overlay"></div>
                    <div class="ss-vc-badge"><span class="ss-vcb-dot"></span><span>24/7 Access</span></div>
                    <div class="ss-vc-content">
                        <div class="ss-vc-icon"><i class="fa-solid fa-book-open-reader"></i></div>
                        <h4>World Academy E-Library Portal</h4>
                        <p>Integrated into Moodle — journals, databases, e-books &amp; librarian support</p>
                    </div>
                </div>
                <div class="ss-chip-row">
                    <div class="ss-avail-chip"><i class="fa-solid fa-clock"></i> 24/7 Access</div>
                    <div class="ss-avail-chip"><i class="fa-solid fa-globe"></i> Online Only</div>
                    <div class="ss-avail-chip"><i class="fa-solid fa-graduation-cap"></i> Via Moodle LMS</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== 4. TECH SUPPORT ======================== -->
<section class="ss-service-block ss-svc-tinted" id="ss-tech">
    <div class="container">
        <div class="row g-5 align-items-center flex-row-reverse">
            <!-- Visual -->
            <div class="col-lg-5 ss-reveal-r">
                <div class="ss-visual-card ss-vc-tch">
                    <div class="ss-vc-bg"></div>
                    <div class="ss-vc-bg-dots"></div>
                    <div class="ss-vc-overlay"></div>
                    <div class="ss-vc-badge"><span class="ss-vcb-dot"></span><span>Help Desk Live</span></div>
                    <div class="ss-vc-content">
                        <div class="ss-vc-icon"><i class="fa-solid fa-headset"></i></div>
                        <h4>Online Technical Assistance</h4>
                        <p>Comprehensive LMS &amp; technology support for uninterrupted learning</p>
                    </div>
                </div>
                <div class="ss-chip-row">
                    <div class="ss-chip"><i class="fa-solid fa-ticket" style="color:var(--ss-tech)"></i> Ticketing System</div>
                    <div class="ss-chip"><i class="fa-solid fa-envelope" style="color:var(--ss-tech)"></i> Email Help Desk</div>
                    <div class="ss-chip"><i class="fa-solid fa-rotate" style="color:var(--ss-tech)"></i> Fast Response</div>
                </div>
            </div>
            <!-- Content -->
            <div class="col-lg-7 ss-reveal-l">
                <div class="ss-svc-label ss-lbl-tch"><i class="fa-solid fa-laptop-code fa-xs"></i> Online Technical Assistance</div>
                <h2 class="ss-svc-title">Seamless Learning,<br><span style="color:var(--ss-tech)">Zero Tech Barriers</span></h2>
                <p class="ss-svc-lead">World Academy offers comprehensive technical support to assist students with the use of the Learning Management System (Moodle) and related technologies — ensuring a smooth and successful learning experience at every stage.</p>
                <ul class="ss-feature-list">
                    <li>
                        <i class="fa-solid fa-headset ss-fi-tch"></i>
                        Access to 24/7 help desk resources via email and ticketing system
                    </li>
                    <li>
                        <i class="fa-solid fa-key ss-fi-tch"></i>
                        Support for login issues and password recovery
                    </li>
                    <li>
                        <i class="fa-solid fa-bug ss-fi-tch"></i>
                        Troubleshooting course access, video playback, assignment submission, and discussion forums
                    </li>
                    <li>
                        <i class="fa-solid fa-globe ss-fi-tch"></i>
                        Guidance on browser compatibility and internet requirements
                    </li>
                    <li>
                        <i class="fa-solid fa-chalkboard-user ss-fi-tch"></i>
                        Instructors trained to support basic navigation and escalate when needed
                    </li>
                </ul>
                <div class="ss-callout ss-call-green">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <p>Students are encouraged to <strong>report technical issues promptly</strong> to avoid disruptions to their coursework. Do not wait until a deadline to seek help.</p>
                </div>
                <!-- Email card -->
                <div style="background:var(--ss-white);border-radius:var(--ss-rad-lg);border:1px solid rgba(30,122,90,.15);padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;margin-top:1.25rem;flex-wrap:wrap;">
                    <div style="width:46px;height:46px;border-radius:12px;background:rgba(30,122,90,.1);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--ss-tech);flex-shrink:0;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-size:.78rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--ss-muted);margin-bottom:2px;">Technical Support Email</div>
                        <a href="mailto:info@worldacademy.uk" style="font-family:'Outfit',sans-serif;font-size:1rem;font-weight:800;color:var(--ss-tech);text-decoration:none;">info@worldacademy.uk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== CTA ======================== -->
<section class="ss-cta-sec">
    <div class="ss-cta-orb ss-cta-o1"></div>
    <div class="ss-cta-orb ss-cta-o2"></div>
    <div class="container">
        <div class="ss-cta-inner">
            <div class="ss-eyebrow" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--ss-gold-l);margin-bottom:1rem;">
                <i class="fa-solid fa-hands-holding-circle fa-xs"></i> We're Here for You
            </div>
            <h2>Ready to Access<br>Your Support Services?</h2>
            <p>Whether you need academic guidance, research resources, or technical assistance — our team is dedicated to helping you succeed every step of the way.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/contact" class="ss-btn-cta-g"><i class="fa-solid fa-envelope"></i> Contact Us</a>
                <a href="/prospective-student-admission-and-reactivation" class="ss-btn-cta-o"><i class="fa-solid fa-graduation-cap"></i> Admission Info</a>
            </div>
        </div>
    </div>
</section>

@push("js")

<script>

    /* ── Scroll Reveal ── */
    const ssObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('ss-vis');
                ssObserver.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.ss-reveal, .ss-reveal-l, .ss-reveal-r').forEach(el => ssObserver.observe(el));

    /* ── Smooth scroll for quick nav pills ── */
    document.querySelectorAll('a[href^="#ss-"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /* ── Counter animation for stats ── */
    function animateCounter(el, target, suffix) {
        let start = 0;
        const step = target / 40;
        const timer = setInterval(() => {
            start += step;
            if (start >= target) { start = target; clearInterval(timer); }
            el.textContent = Math.floor(start) + suffix;
        }, 30);
    }

</script>
@endpush

@endsection