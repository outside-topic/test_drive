@extends('components.layouts.home-layout')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="adm-hero">
    <div class="adm-hero-dots"></div>
    <div class="hero-orb orb-1"></div>
    <div class="hero-orb orb-2"></div>
    <div class="hero-orb orb-3"></div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- Left text -->
            <div class="col-lg-6">
                <div class="adm-hero-content">
                    
                    <h1 class="adm-hero-h1">
                        Begin Your<br>
                        <em>Academic Journey</em><br>
                        at World Academy
                    </h1>
                    <p class="adm-hero-desc">
                        Explore our admission guidelines, degree pathways, application steps, and student rights — everything you need to start or continue your academic career with confidence.
                    </p>
                    <div class="adm-hero-actions">
                        <a href="#sec-steps" class="adm-btn-hero-pri"><i class="fa-solid fa-rocket"></i> Start Your Application</a>
                        <a href="#sec-degrees" class="adm-btn-hero-sec"><i class="fa-solid fa-book-open"></i> View Programs</a>
                    </div>
                    
                </div>
            </div>
            <!-- Right image card -->
            <div class="col-lg-5 offset-lg-1">
                <div class="adm-hero-img-wrap reveal-right">
                    <img src="{{ asset('frontend/images/grvimg.jpg') }}" alt="Students at World Academy campus">
                    <div class="adm-hero-img-overlay"></div>
                    <div class="adm-hero-img-badge">
                        <div class="adm-badge-icon"><i class="fa-solid fa-medal"></i></div>
                        <div class="badge-text">
                            <strong>Globally Recognised Degrees</strong>
                            <small>Internationally accredited programmes</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<div class="adm-bc-strip">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house fa-xs me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item active" aria-current="page">Admission &amp; Application</li>
            </ol>
        </nav>
    </div>
</div>

<!-- ===================== WHY BIRCHWOOD — FEATURE CARDS ===================== -->
<section class="adm-section-pad" id="sec-why">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 reveal-left">
                <div class="adm-s-eyebrow"><i class="fa-solid fa-star fa-xs"></i> Why Choose Us</div>
                <h2 class="adm-s-title">A World-Class Education<br><span>Built Around You</span></h2>
                <p class="adm-s-desc">World Academy offers flexible, internationally recognised programmes designed for professionals and graduates who demand academic excellence without compromise.</p>
            </div>
            <div class="col-lg-5 offset-lg-1 reveal-right">
                <div class="row g-3">
                    <div class="col-6"><div style="background:linear-gradient(135deg,var(--pri),var(--pri-l));border-radius:16px;padding:1.5rem;text-align:center;color:#fff;">
                        <div style="font-family:'Outfit',sans-serif;font-size:2.5rem;font-weight:900;color:var(--gold-l)">10K+</div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.65);text-transform:uppercase;letter-spacing:1px">Graduates</div>
                    </div></div>
                    <div class="col-6"><div style="background:linear-gradient(135deg,var(--sec),#6a1c33);border-radius:16px;padding:1.5rem;text-align:center;color:#fff;">
                        <div style="font-family:'Outfit',sans-serif;font-size:2.5rem;font-weight:900;color:var(--gold-l)">40+</div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.65);text-transform:uppercase;letter-spacing:1px">Specializations</div>
                    </div></div>
                    <div class="col-6"><div style="background:linear-gradient(135deg,#b8922a,var(--gold));border-radius:16px;padding:1.5rem;text-align:center;color:#fff;">
                        <div style="font-family:'Outfit',sans-serif;font-size:2.5rem;font-weight:900;color:#fff">17+</div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.75);text-transform:uppercase;letter-spacing:1px">Years Experience</div>
                    </div></div>
                    <div class="col-6"><div style="background:linear-gradient(135deg,#2e8b57,#1e7a48);border-radius:16px;padding:1.5rem;text-align:center;color:#fff;">
                        <div style="font-family:'Outfit',sans-serif;font-size:2.5rem;font-weight:900;color:var(--gold-l)">100%</div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.65);text-transform:uppercase;letter-spacing:1px">Online Access</div>
                    </div></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.05s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-teal"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h4>Doctoral Programs</h4>
                    <p>Our DBA programme is designed for seasoned professionals ready to lead research and make an impact in the business world.</p>
                    <a href="/doctorate" class="adm-feat-arrow">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.1s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-rose"><i class="fa-solid fa-briefcase"></i></div>
                    <h4>MBA Programme</h4>
                    <p>Advance your career with our internationally recognised MBA, built for working professionals with flexible online delivery.</p>
                    <a href="/mba" class="adm-feat-arrow">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.15s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-gold"><i class="fa-solid fa-award"></i></div>
                    <h4>Master's Degrees</h4>
                    <p>Specialise in your field with our master's programmes offering a focused curriculum and real-world applicability.</p>
                    <a href="/master" class="adm-feat-arrow">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.2s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-slate"><i class="fa-solid fa-laptop-code"></i></div>
                    <h4>100% Distance Learning</h4>
                    <p>Study from anywhere in the world with our fully online programmes, designed to fit around your professional life.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.25s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-green"><i class="fa-solid fa-rotate"></i></div>
                    <h4>Exemption for 2nd MBA</h4>
                    <p>For those who wish to do 2 MBA parallely, can be exempted for the compulsory modules.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.3s">
                <div class="adm-feat-card">
                    <div class="adm-feat-icon adm-fi-indigo"><i class="fa-solid fa-shield-halved"></i></div>
                    <h4>FERPA Protected</h4>
                    <p>Your academic records are fully protected under Federal law. We treat your personal data with the highest integrity.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== APPLICATION STEPS ===================== -->
<section class="adm-steps-section adm-section-pad" id="sec-steps">
    <div class="adm-hero-dots"></div>
    <div class="container" style="position:relative;z-index:5">
        <div class="text-center mb-5 reveal">
            <div class="adm-s-eyebrow" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--gold-l)"><i class="fa-solid fa-map fa-xs"></i> How to Apply</div>
            <h2 class="adm-s-title" style="color:#fff">Your Application <span style="color:var(--gold-l)">Step by Step</span></h2>
            <p class="adm-s-desc" style="color:rgba(255,255,255,.6);margin:0 auto">Follow these simple steps to begin your academic journey at World Academy.</p>
        </div>
        <div class="row align-items-start g-3">
            <div class="col-md-6 col-lg reveal" style="transition-delay:.05s" data-step="1">
                <div class="adm-step-card" data-step="01">
                    <div class="step-num">01</div>
                    <h5>Submit Documents</h5>
                    <p>Provide all the required documents to start your application procedure.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg reveal" style="transition-delay:.1s">
                <div class="adm-step-card" data-step="02">
                    <div class="step-num">02</div>
                    <h5>Admissions Review</h5>
                    <p>Our admissions team will review your application and contact you with a decision via email.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg reveal" style="transition-delay:.15s">
                <div class="adm-step-card" data-step="03">
                    <div class="step-num">03</div>
                    <h5>Complete Application</h5>
                    <p>If Selected then Fill out the provided application form with your personal details and selected programme.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg reveal" style="transition-delay:.2s">
                <div class="adm-step-card" data-step="04">
                    <div class="step-num">04</div>
                    <h5>Offer letter & Invoice</h5>
                    <p>Receive offer letter and enrollment invoice after formal completed application.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg reveal" style="transition-delay:.25s">
                <div class="adm-step-card" data-step="05">
                    <div class="step-num" style="background:linear-gradient(135deg,var(--sec),#a83058)">05</div>
                    <h5>Enrol & Commence Study</h5>
                    <p>Once accepted, pay atleast 1st installment to join the programme and commence study materials.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== DEGREE REQUIREMENTS ===================== -->
<section class="adm-section-pad" id="sec-degrees" style="background:var(--white)">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="adm-s-eyebrow"><i class="fa-solid fa-layer-group fa-xs"></i> Admission Requirements</div>
            <h2 class="adm-s-title">Requirements by <span>Degree Level</span></h2>
            <p class="adm-s-desc mx-auto">Each programme has tailored admission requirements. Select your degree level to view what you need to apply.</p>
        </div>

        <div class="row g-4">
            <!-- Tab buttons -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-3">
                    <button class="adm-degree-tab-btn active" data-target="panel-doctoral" id="btn-doctoral">
                        <div class="dtb-icon adm-fi-teal"><i class="fa-solid fa-user-doctor"></i></div>
                        <h5>Doctoral (DBA)</h5>
                        <p class="text-muted">Doctor of Business Administration</p>
                    </button>
                    <button class="adm-degree-tab-btn" data-target="panel-mba" id="btn-mba">
                        <div class="dtb-icon adm-fi-rose"><i class="fa-solid fa-briefcase"></i></div>
                        <h5>MBA Programme</h5>
                        <p class="text-muted">Master of Business Administration</p>
                    </button>
                    
                </div>
            </div>

            <!-- Panel -->
            <div class="col-lg-8 reveal-right">
                <div class="adm-degree-content-panel">

                    <!-- Doctoral -->
                    <div class="adm-degree-panel active" id="panel-doctoral">
                        <div class="adm-degree-panel-header">
                            <div class="adm-dp-icon adm-fi-teal"><i class="fa-solid fa-user-doctor"></i></div>
                            <div class="adm-dp-title">
                                <h3>Doctor of Business Administration</h3>
                                <p>60 credits required · Advanced research programme</p>
                            </div>
                        </div>
                        <div class="adm-degree-panel-body">
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Completed master's degree in business <strong>OR</strong> master's degree plus 4 years of verifiable business experience.</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Work experience within a for-profit firm, non-profit organisation, and/or governmental entity (including NGOs).</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Official master's degree transcript submitted directly from the awarding institution.</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Essay outlining how earning the DBA degree would advance your knowledge and career goals.</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Transfer students must supply official transcripts from all previously attended colleges or universities.</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-teal"><i class="fa-solid fa-check"></i></span>Valid government-issued photo ID and updated professional resume.</div>
                            <div class="adm-pol-callout adm-pc-info mt-3">
                                <i class="fa-solid fa-circle-info"></i>
                                <p>All documents not in English must be accompanied by a <strong>certified translated copy</strong>.</p>
                            </div>
                        </div>
                    </div>

                    <!-- MBA -->
                    <div class="adm-degree-panel" id="panel-mba">
                        <div class="adm-degree-panel-header">
                            <div class="adm-dp-icon adm-fi-rose"><i class="fa-solid fa-briefcase"></i></div>
                            <div class="adm-dp-title">
                                <h3>Master of Business Administration</h3>
                                <p>45 credits required · Professional leadership programme</p>
                            </div>
                        </div>
                        <div class="adm-degree-panel-body">
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>Certified copies of results slips/transcripts and certificates of previous Education (Bachelor’s degree/ PGD/HND/Diploma). (PDF file format).</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>Latest CV / Resume (PDF file format).</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>Passport Sized Photo (JPG or PNG file format).</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>A signed reference letter. (PDF file format).</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>Passport copy (JPG or PNG file format) or National ID card.</div>
                            <div class="adm-req-item"><span class="adm-req-check adm-rc-rose"><i class="fa-solid fa-check"></i></span>Personal Statement (Minimum 500 words) [about, why are you interested to study in this programme].</div>
                            <div class="adm-pol-callout adm-pc-warn mt-3">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <p>Official undergraduate degree transcript in business, marketing, management, statistics, or related field — minimum GPA of.</p>
                            </div>
                        </div>
                    </div>



                </div><!-- /adm-degree-content-panel -->
            </div>
        </div>
    </div>
</section>

<!-- ===================== FEE & REACTIVATION ===================== -->
<section class="adm-section-pad adm-fee-section" id="sec-fee">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="adm-s-eyebrow"><i class="fa-solid fa-file-invoice-dollar fa-xs"></i> Fees &amp; Application</div>
            <h2 class="adm-s-title">Application Fee &amp; <span>Reactivation Policy</span></h2>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5 reveal-left">
                <div class="adm-fee-card-big h-100">
                    <div class="adm-fee-amount-big">$150 <small>USD</small></div>
                    <h3>Non-Refundable Registration Fee</h3>
                    <p>All individuals applying for admission must complete an application and submit this fee. Once received, the admissions team will begin reviewing your documents and contact you with further instructions.</p>
                    <p>Checks and money orders should be made payable to <strong style="color:rgba(255,255,255,.9)">World Academy</strong>.</p>
                    <div class="adm-fee-methods">
                        <span class="adm-fee-tag"><i class="fa-solid fa-money-check me-1"></i>Check</span>
                        <span class="adm-fee-tag"><i class="fa-solid fa-file-invoice me-1"></i>Money Order</span>
                        <span class="adm-fee-tag"><i class="fa-solid fa-credit-card me-1"></i>Credit Card</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-4 h-100">
                    <div class="col-12 reveal" style="transition-delay:.1s">
                        <div class="adm-info-block">
                            <h5><i class="fa-solid fa-rotate" style="color:var(--pri)"></i> Reactivation of Application</h5>
                            <p>An individual who has been accepted but has not enrolled in any courses will have their original application and registration fee remain active for <strong>one (1) year</strong> from the term of initial acceptance.</p>
                            <div class="warn-badge">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>If more than 1 year passes without enrollment, a completely new application and fee must be submitted.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 reveal" style="transition-delay:.15s">
                        <div class="adm-info-block">
                            <h5><i class="fa-solid fa-calendar-check" style="color:var(--pri)"></i> Registration</h5>
                            <p>Students register by email or in person during the designated period listed in the academic calendar. A <strong>Course Registration Form</strong> must be submitted.</p>
                        </div>
                    </div>
                    <div class="col-md-6 reveal" style="transition-delay:.2s">
                        <div class="adm-info-block">
                            <h5><i class="fa-solid fa-compass" style="color:var(--gold)" ></i> Orientation</h5>
                            <p>All new and returning students (absent for one or more terms) must complete an orientation programme. An <strong>e-Library orientation</strong> is mandatory in the first term.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== GRADUATION ===================== -->
<section class="adm-section-pad adm-grad-section" id="sec-graduation">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 reveal-left">
                <div class="adm-s-eyebrow"><i class="fa-solid fa-award fa-xs"></i> Graduation</div>
                <h2 class="adm-s-title">Graduation Requirements<br><span>Policy</span></h2>
                <p class="adm-s-desc">To have a degree conferred, students must fulfil all academic, financial, and procedural requirements.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 reveal" style="transition-delay:.05s"><div class="adm-grad-stat-card bt-teal"><div class="adm-grad-num c-teal">3.0</div><h6>Min. GPA Required</h6><p>Cumulative grade point average</p></div></div>
                    <div class="col-6 reveal" style="transition-delay:.1s"><div class="adm-grad-stat-card bt-rose"><div class="adm-grad-num c-rose">3×</div><h6>Annual Conferments</h6><p>At end of each academic session</p></div></div>
                    <div class="col-6 reveal" style="transition-delay:.15s"><div class="adm-grad-stat-card bt-gold"><div class="adm-grad-num c-gold">60</div><h6>DBA Credits Required</h6><p>Doctor of Business Administration</p></div></div>
                    <div class="col-6 reveal" style="transition-delay:.2s"><div class="adm-grad-stat-card bt-slate"><div class="adm-grad-num c-slate">45</div><h6>MBA Credits Required</h6><p>Master of Business Administration</p></div></div>
                </div>
            </div>
        </div>

        <!-- Credentials table -->
        <div class="row reveal">
            <div class="col-lg-8 mx-auto">
                <div class="adm-adm-cred-table-wrap">
                    <table class="adm-cred-table">
                        <thead>
                            <tr><th>Programme</th><th>Credits Required</th><th>Credential Awarded</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Business Administration</td><td><span class="cred-badge">60 Credits</span></td><td>Doctor of Business Administration (DBA)</td></tr>
                            <tr><td>Business Administration</td><td><span class="cred-badge">45 Credits</span></td><td>Master of Business Administration (MBA)</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Credit unit visual -->
        <div class="row mt-4 reveal">
            <div class="col-lg-10 mx-auto">
                <div class="text-center mb-3">
                    <h5 style="font-family:'Outfit',sans-serif;font-weight:700;color:#1a2d3a">Definition of a Unit of Credit <span style="font-size:.8rem;color:var(--muted);font-weight:400">— Carnegie Method</span></h5>
                </div>
                <div class="adm-credit-flow">
                    <div class="adm-cf-pill"><div class="n">1</div><div class="l">Credit Hour</div></div>
                    <div class="adm-cf-eq">=</div>
                    <div class="adm-cf-pill"><div class="n">15</div><div class="l">Theory Hours</div></div>
                    <div class="adm-cf-eq">→</div>
                    <div class="adm-cf-pill" style="background:rgba(133,35,65,.06);border-color:rgba(133,35,65,.15)"><div class="n" style="color:var(--sec)">3</div><div class="l">Credits/Course</div></div>
                    <div class="adm-cf-eq">=</div>
                    <div class="adm-cf-pill" style="background:rgba(133,35,65,.06);border-color:rgba(133,35,65,.15)"><div class="n" style="color:var(--sec)">45</div><div class="l">Instruction Hours</div></div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===================== POLICIES ACCORDION ===================== -->
<section class="adm-section-pad adm-policy-section" id="sec-policies">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="adm-s-eyebrow"><i class="fa-solid fa-file-lines fa-xs"></i> Academic Policies</div>
            <h2 class="adm-s-title">Key Policies &amp; <span>Student Regulations</span></h2>
            <p class="adm-s-desc mx-auto">Read through our core academic policies covering withdrawal, make-up work, credit transfers, and your rights under FERPA.</p>
        </div>

        <div class="row">
            <div class="col-lg-9 mx-auto reveal">
                <div class="adm-pol-accordion">

                    <!-- Withdrawal -->
                    <div class="adm-pol-accordion-item">
                        <button class="adm-pol-acc-btn" data-acc="acc-withdrawal">
                            <div class="adm-pol-acc-icon adm-fi-indigo"><i class="fa-solid fa-file-signature"></i></div>
                            <span class="adm-pol-acc-title">Course Withdrawal Policy</span>
                            <i class="fa-solid fa-chevron-down adm-pol-acc-chevron"></i>
                        </button>
                        <div class="adm-pol-acc-body" id="acc-withdrawal">
                            <p style="font-size:.9rem;color:var(--muted);margin-bottom:1rem">To apply for a withdrawal, students must notify the Registrar's Office in writing or orally. The Registrar will document reasons and date of the request.</p>
                            <ul class="adm-pol-list-clean">
                                <li><span class="adm-plc-dot" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-check fa-xs"></i></span>Withdrawals during the drop/add period are eligible for a refund per the Cancellation and Refund Policy.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-check fa-xs"></i></span>A student may withdraw from a class and receive a <strong>"W"</strong> notation until the day before the final exam.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-check fa-xs"></i></span>Medical withdrawals require appropriate documentation via the "Withdrawal Form" on the World Academy website. An approved medical withdrawal records <strong>"I"</strong> for each course.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-check fa-xs"></i></span>Unsatisfactory academic performance after the deadline will not be accepted as grounds for withdrawal.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-check fa-xs"></i></span>Withdrawal during an academic dishonesty review does not protect a student from an appropriate grade being assigned.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Make-up work -->
                    <div class="adm-pol-accordion-item">
                        <button class="adm-pol-acc-btn" data-acc="acc-makeup">
                            <div class="adm-pol-acc-icon adm-fi-green"><i class="fa-solid fa-pen-to-square"></i></div>
                            <span class="adm-pol-acc-title">Make-up Work &amp; Incomplete Grades</span>
                            <i class="fa-solid fa-chevron-down adm-pol-acc-chevron"></i>
                        </button>
                        <div class="adm-pol-acc-body" id="acc-makeup">
                            <p style="font-size:.9rem;color:var(--muted);margin-bottom:1rem">Students unable to complete work by the end of the course may be granted an incomplete grade <strong>(I)</strong> with the instructor's approval, on a case-by-case basis.</p>
                            <div class="adm-pol-callout adm-pc-warn">
                                <i class="fa-solid fa-hourglass-half"></i>
                                <p><strong>3-Day Deadline:</strong> Make-up arrangements must be completed within <strong>three (3) days</strong> from the end of the course. Failure without administrative approval results in a failing grade.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Credit Transfer -->
                    <div class="adm-pol-accordion-item">
                        <button class="adm-pol-acc-btn" data-acc="acc-transfer">
                            <div class="adm-pol-acc-icon adm-fi-teal"><i class="fa-solid fa-shuffle"></i></div>
                            <span class="adm-pol-acc-title">Transfer of Credits</span>
                            <i class="fa-solid fa-chevron-down adm-pol-acc-chevron"></i>
                        </button>
                        <div class="adm-pol-acc-body" id="acc-transfer">
                            <div class="adm-pol-callout adm-pc-green">
                                <i class="fa-solid fa-circle-check"></i>
                                <p>Students may qualify to use <strong>up to 18 credits</strong> earned at other institutions. Speak to your admissions agent for details.</p>
                            </div>
                            <ul class="adm-pol-list-clean mt-2">
                                <li><span class="adm-plc-dot" style="background:rgba(39,81,96,.1);color:var(--pri)"><i class="fa-solid fa-check fa-xs"></i></span>Credits evaluated on a course-by-course basis for similar content and objectives.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(39,81,96,.1);color:var(--pri)"><i class="fa-solid fa-check fa-xs"></i></span>Only credits with a grade of <strong>"B" or higher</strong> will be accepted. Transfer is at the discretion of World Academy.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(39,81,96,.1);color:var(--pri)"><i class="fa-solid fa-check fa-xs"></i></span>Transfer of World Academy credits to another institution is at that institution's discretion.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(39,81,96,.1);color:var(--pri)"><i class="fa-solid fa-check fa-xs"></i></span>World Academy does <strong>not</strong> award credits for work experience or examinations.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- FERPA -->
                    <div class="adm-pol-accordion-item">
                        <button class="adm-pol-acc-btn" data-acc="acc-ferpa">
                            <div class="adm-pol-acc-icon adm-fi-slate"><i class="fa-solid fa-shield-halved"></i></div>
                            <span class="adm-pol-acc-title">Family Educational Rights &amp; Privacy Act (FERPA)</span>
                            <i class="fa-solid fa-chevron-down adm-pol-acc-chevron"></i>
                        </button>
                        <div class="adm-pol-acc-body" id="acc-ferpa">
                            <div class="adm-pol-callout adm-pc-info">
                                <i class="fa-solid fa-shield-halved"></i>
                                <p>Federal and State laws restrict the release of confidential student records. Students have the right to inspect their educational records and are protected from disclosure without written consent, except for subpoenaed court requests.</p>
                            </div>
                            <ul class="adm-pol-list-clean mt-2">
                                <li><span class="adm-plc-dot" style="background:rgba(74,124,153,.12);color:#3a7a96"><i class="fa-solid fa-check fa-xs"></i></span>Students must make <strong>written requests</strong> for transcripts and academic records.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(74,124,153,.12);color:#3a7a96"><i class="fa-solid fa-check fa-xs"></i></span>Requests by <strong>unauthorised third parties</strong> will not be honoured.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(74,124,153,.12);color:#3a7a96"><i class="fa-solid fa-check fa-xs"></i></span><strong>Telephone requests</strong> for academic records will not be honoured.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Admission policy general -->
                    <div class="adm-pol-accordion-item">
                        <button class="adm-pol-acc-btn" data-acc="acc-policy">
                            <div class="adm-pol-acc-icon adm-fi-rose"><i class="fa-solid fa-book-open-reader"></i></div>
                            <span class="adm-pol-acc-title">General Admission Policy Purpose</span>
                            <i class="fa-solid fa-chevron-down adm-pol-acc-chevron"></i>
                        </button>
                        <div class="adm-pol-acc-body" id="acc-policy">
                            <p style="font-size:.9rem;color:#556;line-height:1.75;">This policy is designed to establish uniform parameters for the admission of students consistent with licensing authorizations of World Academy. All admissions criteria for academic programs are established in accordance with the standards of applicable licensing bodies.</p>
                            <ul class="adm-pol-list-clean mt-2">
                                <li><span class="adm-plc-dot" style="background:rgba(133,35,65,.1);color:var(--sec)"><i class="fa-solid fa-check fa-xs"></i></span>Completed World Academy application form.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(133,35,65,.1);color:var(--sec)"><i class="fa-solid fa-check fa-xs"></i></span>Valid government-issued photo identification.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(133,35,65,.1);color:var(--sec)"><i class="fa-solid fa-check fa-xs"></i></span>Updated professional resume.</li>
                                <li><span class="adm-plc-dot" style="background:rgba(133,35,65,.1);color:var(--sec)"><i class="fa-solid fa-check fa-xs"></i></span>All non-English documents must include a certified translated copy.</li>
                            </ul>
                        </div>
                    </div>

                </div><!-- /adm-pol-accordion -->
            </div>
        </div>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="adm-cta-section" id="sec-cta">
    <div class="adm-hero-dots"></div>
    <div class="adm-cta-section adm-cta-section-1"></div>
    <div class="adm-cta-section adm-cta-section-2"></div>
    <div class="adm-cta-content reveal">
        <div class="container">
            <div class="adm-s-eyebrow justify-content-center mx-auto d-inline-flex" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--gold-l)"><i class="fa-solid fa-rocket fa-xs"></i> Ready to Apply?</div>
            <h2>Your Future Starts<br>Right Here</h2>
            <p>Join thousands of graduates who have transformed their careers with a World Academy degree. Take the first step today.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="#sec-steps" class="adm-btn-cta-primary"><i class="fa-solid fa-paper-plane"></i> Apply Now</a>
                <a href="/contact" class="adm-btn-cta-outline"><i class="fa-solid fa-headset"></i> Speak to an Advisor</a>
            </div>
        </div>
    </div>
</section>


@push("js")
    <script>
        /* ── Scroll reveal ── */
        const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
        }, { threshold: 0.08 });
        revealEls.forEach(el => io.observe(el));

        /* ── Degree tabs ── */
        document.querySelectorAll('.adm-degree-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.adm-degree-tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.adm-degree-panel').forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(btn.dataset.target).classList.add('active');
            });
        });

        /* ── Accordion ── */
        document.querySelectorAll('.adm-pol-acc-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const bodyId = btn.dataset.acc;
                const body   = document.getElementById(bodyId);
                const isOpen = btn.classList.contains('open');

                // close all
                document.querySelectorAll('.adm-pol-acc-btn').forEach(b => b.classList.remove('open'));
                document.querySelectorAll('.adm-pol-acc-body').forEach(b => b.classList.remove('open'));

                if (!isOpen) { btn.classList.add('open'); body.classList.add('open'); }
            });
        });
    </script>
@endpush

@endsection