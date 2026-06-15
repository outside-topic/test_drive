@extends('components.layouts.home-layout')

@section('content')

<!-- Section: Assessment Hero -->
<section class="assessment-hero">
    <div class="container">
        <div class="assessment-hero-content">
            <nav aria-label="breadcrumb" class="premium-breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/courses">Programs</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assessment Framework</li>
                </ol>
            </nav>

            <div class="glass-header-card">
                <span class="assessment-subtitle">Excellence in Academic Standards</span>
                <h1 class="assessment-title">MBA & Master's Assessment Framework</h1>
                <p class="assessment-description">
                    World Academy's comprehensive assessment system ensures academic excellence through practical
                    application and rigorous evaluation standards. Our framework is designed to bridge the gap between
                    academic theory and professional mastery.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#framework-details" class="btn btn-primary-modern px-4 py-3 rounded-pill">
                        Explore Framework <i class="fa-solid fa-arrow-down ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Assessment Overview -->
<section id="framework-details" class="assessment-overview">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Text Content -->
            <div class="col-lg-7">
                <div class="section-tag">
                    <i class="fa-solid fa-microscope"></i>
                    <span>Comprehensive Evaluation</span>
                </div>
                <h2 class="overview-title">Assessment Overview</h2>
                <p class="overview-lead">
                    Our assignment-based assessment methodology ensures comprehensive evaluation of both theoretical
                    knowledge and practical application capabilities.
                </p>
            </div>

            <!-- Image Content -->
            <div class="col-lg-5">
                <div class="overview-image-container">
                    <div class="image-accent-border"></div>
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                        alt="Assessment and Planning" class="overview-image">
                </div>
            </div>

            <div class="col-12">
                <!-- Focus Card -->
                <div class="focus-card">
                    <div class="focus-card-title">
                        <i class="fa-solid fa-bullseye text-gold"></i>
                        <span>Key Focus Areas</span>
                    </div>
                    <p class="focus-card-text">
                        All learners must complete application-oriented assignments designed to test their theoretical
                        understanding and practical application of models and frameworks. Expert tutors provide guidance
                        on tasks, grading criteria, and structural requirements.
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section: Key Metrics -->
<section class="assessment-metrics pb-5">
    <div class="container">
        <div class="metrics-grid">
            <!-- Metric 1 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-copy"></i>
                </div>
                <div class="metric-value">25%</div>
                <div class="metric-label">Max Plagiarism Allowed</div>
            </div>

            <!-- Metric 2 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div class="metric-value">2</div>
                <div class="metric-label">Step Verification</div>
            </div>

            <!-- Metric 3 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <div class="metric-value">100%</div>
                <div class="metric-label">Quality Assurance</div>
            </div>

            <!-- Metric 4 -->
            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-infinity"></i>
                </div>
                <div class="metric-value">Infinite</div>
                <div class="metric-label">Tutor Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Confidentiality & Ethics -->
<section class="ethics-section pt-5 pb-5">
    <div class="container">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <div class="section-tag">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Academic Standards</span>
                </div>
                <h2 class="overview-title">Confidentiality & Ethics</h2>
            </div>
        </div>
        <div class="ethics-grid">
            <!-- Ethics 1 -->
            <div class="ethics-card">
                <div class="ethics-icon"><i class="fa-solid fa-building-shield"></i></div>
                <h4 class="ethics-card-title">Organizational Data</h4>
                <p class="ethics-card-text">Use real business data only with proper permission. Anonymity must be
                    respected where required by your organization.</p>
            </div>
            <!-- Ethics 2 -->
            <div class="ethics-card">
                <div class="ethics-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                <h4 class="ethics-card-title">Academic Integrity</h4>
                <p class="ethics-card-text">Plagiarism and collusion are serious offences. Up to 25% similarity is
                    allowed only with proper academic citation.</p>
            </div>
            <!-- Ethics 3 -->
            <div class="ethics-card">
                <div class="ethics-icon"><i class="fa-solid fa-pen-fancy"></i></div>
                <h4 class="ethics-card-title">Language Standards</h4>
                <p class="ethics-card-text">Formal academic English only. Avoid first-person writing ("I", "we", etc.)
                    to maintain professional objectivity.</p>
            </div>
            <!-- Ethics 4 -->
            <div class="ethics-card">
                <div class="ethics-icon"><i class="fa-solid fa-file-signature"></i></div>
                <h4 class="ethics-card-title">Presentation Quality</h4>
                <p class="ethics-card-text">Clear structure, professional layout, and valid referencing contribute
                    significantly to your final grade.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section: AI Usage Policy -->
<section class="ai-policy-section">
    <div class="container">
        <div class="ai-policy-card">
            <div class="ai-policy-content">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="section-tag">
                            <i class="fa-solid fa-robot"></i>
                            <span>AI Usage Policy</span>
                        </div>
                        <h2 class="overview-title">Academic Authenticity</h2>
                        <p class="overview-lead mb-4">Your original ideas and critical thinking are what matter most in
                            our assessment framework.</p>

                        <div class="ai-point">
                            <i class="fa-solid fa-circle-check"></i>
                            <div><span class="ai-point-text">Original Thought Required:</span> Assignments must reflect
                                your own thinking and understanding.</div>
                        </div>
                        <div class="ai-point">
                            <i class="fa-solid fa-circle-check"></i>
                            <div><span class="ai-point-text">AI Content Restrictions:</span> AI-generated content is
                                discouraged across all submissions.</div>
                        </div>
                        <div class="ai-point">
                            <i class="fa-solid fa-circle-check"></i>
                            <div><span class="ai-point-text">Detection Threshold:</span> Detection score above 25% will
                                require revision and resubmission.</div>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center d-none d-lg-block">
                        <div class="icon-circle-lg bg-primary-light text-primary-color mx-auto"
                            style="width: 150px; height: 150px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Approval Process -->
<section class="approval-process-section">
    <div class="container">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <div class="section-tag">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Quality Gate</span>
                </div>
                <h2 class="overview-title">Assignment Approval Process</h2>
                <p class="overview-lead mx-auto" style="max-width: 800px;">We facilitate a structured two-step
                    verification and approval process for all assignments and ARP (Action Research Paper).</p>
            </div>
        </div>

        <div class="approval-steps">
            <!-- Step 1 -->
            <div class="approval-step">
                <div class="step-num-big">01</div>
                <div>
                    <h4 class="ethics-card-title mb-2">Initial Faculty Review</h4>
                    <p class="ethics-card-text mb-0">After submission, assignments are initially reviewed by World
                        Academy faculty using advanced plagiarism detection and AI-content analysis tools, in accordance
                        with our academic integrity guidelines.</p>
                </div>
            </div>
            <!-- Step 2 -->
            <div class="approval-step">
                <div class="step-num-big">02</div>
                <div>
                    <h4 class="ethics-card-title mb-2">University Faculty Approval</h4>
                    <p class="ethics-card-text mb-0">Once an assignment meets the necessary requirements of a complete
                        assignment, it's immediately shared with awarding university faculty for a second-level review
                        and final approval.</p>
                </div>
            </div>
            <!-- Step 3 -->
            <div class="approval-step">
                <div class="step-num-big">03</div>
                <div>
                    <h4 class="ethics-card-title mb-2">Grade Release</h4>
                    <p class="ethics-card-text mb-0">Following their feedback and recommendations, the official grades
                        are released in a timely manner to ensure students receive prompt academic progress updates.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section: Final CTA -->
<section class="assessment-footer-cta">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Excel in Your Higher Education Journey?</h2>
            <p class="cta-desc">Join World Academy's rigorous yet supportive academic environment designed for
                professional success.</p>
            <a href="/courses" class="btn btn-primary-modern px-5 py-3 rounded-pill fs-5">
                Get Started Today <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>


@endsection
