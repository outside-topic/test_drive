@extends('components.layouts.home-layout')

@section('content')



<!-- ======================== HERO ======================== -->
<section class="tf-hero" id="top">
    <div class="tf-hero-grid"></div>
    <div class="tf-hero-orb tf-o1"></div>
    <div class="tf-hero-orb tf-o2"></div>
    <div class="tf-hero-orb tf-o3"></div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="tf-hero-inner">
                    <div class="tf-hero-chip"><span class="dot"></span> Prospective Students</div>
                    <h1 class="tf-hero-h1">Tuition, Fees &amp;<br><em>Financial Aid</em></h1>
                    <p class="tf-hero-desc">Transparent pricing, flexible payment plans, scholarship opportunities, and a clear refund policy — everything you need to plan your education investment at World Academy.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#sec-tuition" class="btn-hero-pri" style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#1a1a1a;font-weight:700;font-size:.9rem;padding:.85rem 1.75rem;border-radius:100px;text-decoration:none;transition:var(--tr);box-shadow:0 4px 20px rgba(212,175,55,.35);"><i class="fa-solid fa-dollar-sign"></i> View Tuition</a>
                        <a href="#sec-scholarship" class="btn-hero-sec" style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;font-weight:600;font-size:.9rem;padding:.85rem 1.75rem;border-radius:100px;text-decoration:none;backdrop-filter:blur(8px);"><i class="fa-solid fa-medal"></i> Scholarships</a>
                    </div>
                    
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <div class="tf-hero-vis reveal-r">
                    <div class="tf-hero-price-stack">
                        <div class="tf-price-float-card">
                            <div class="tf-pfc-label">Doctoral Programme</div>
                            <div class="tf-pfc-prog">Doctor of Business Administration (DBA)</div>
                            <div class="tf-pfc-row">
                                <div class="tf-pfc-item"><div class="val">$400</div><div class="lbl">Per Credit</div></div>
                                <div class="tf-pfc-divider"></div>
                                <div class="tf-pfc-item"><div class="val">$24,150</div><div class="lbl">Total Tuition</div></div>
                                <div class="tf-pfc-divider"></div>
                                <div class="tf-pfc-item"><div class="val">60</div><div class="lbl">Credits</div></div>
                            </div>
                        </div>
                        <div class="tf-price-float-card">
                            <div class="tf-pfc-label">Master's Programme</div>
                            <div class="tf-pfc-prog">Master of Business Administration (MBA)</div>
                            <div class="tf-pfc-row">
                                <div class="tf-pfc-item"><div class="val">$325</div><div class="lbl">Per Credit</div></div>
                                <div class="tf-pfc-divider"></div>
                                <div class="tf-pfc-item"><div class="val">$14,775</div><div class="lbl">Total Tuition</div></div>
                                <div class="tf-pfc-divider"></div>
                                <div class="tf-pfc-item"><div class="val">45</div><div class="lbl">Credits</div></div>
                            </div>
                        </div>
                        <div class="tf-payment-float">
                            <i class="fa-solid fa-credit-card"></i>
                            <p>Accepts <strong>Visa · MasterCard · PayPal · Bank Wire · Check</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<div class="bc">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center align-items-center">
                <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house fa-xs me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tuition &amp; Fees</li>
            </ol>
        </nav>
    </div>
</div>

<!-- ======================== PROGRAM TUITION ======================== -->
<section class="tf-sec tuition-section" id="sec-tuition">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow"><i class="fa-solid fa-graduation-cap fa-xs"></i> Programs &amp; Tuition</div>
            <h2 class="tf-sec-title">Choose Your <span>Academic Programme</span></h2>
            <p class="tf-sec-desc mx-auto">Transparent, all-inclusive tuition rates. Textbook costs are not included. Tuition is subject to change.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <!-- DBA Card -->
            <div class="col-lg-5 col-md-6 reveal-l">
                <div class="tuition-card tc-doctoral">
                    <div class="tc-header">
                        <div class="tc-icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <div class="tc-title">Doctor of Business Administration</div>
                        <div class="tc-subtitle">DBA · Doctoral Programme</div>
                    </div>
                    <div class="tc-body">
                        <div class="tc-price-row">
                            <div class="tc-price-item">
                                <div class="amount">$400<span style="font-size:1.2rem;font-weight:400;color:var(--muted)">.00</span></div>
                                <div class="label">Per Credit Hour</div>
                            </div>
                            <div class="tc-price-divider"></div>
                            <div class="tc-price-item">
                                <div class="amount">$24,150<span style="font-size:1.2rem;font-weight:400;color:var(--muted)">.00</span></div>
                                <div class="label">Total Tuition</div>
                            </div>
                        </div>
                        <ul class="tc-features">
                            <li><i class="fa-solid fa-check"></i> 60 credits required to graduate</li>
                            <li><i class="fa-solid fa-check"></i> 100% online distance learning</li>
                            <li><i class="fa-solid fa-check"></i> Internationally recognised credential</li>
                            <li><i class="fa-solid fa-check"></i> Flexible payment plans available</li>
                            <li><i class="fa-solid fa-check"></i> Scholarship opportunities available</li>
                        </ul>
                        <div class="tc-note"><i class="fa-solid fa-triangle-exclamation"></i> Textbook cost is not included in tuition.</div>
                    </div>
                </div>
            </div>
            <!-- MBA Card -->
            <div class="col-lg-5 col-md-6 reveal-r">
                <div class="tuition-card tc-mba">
                    <div class="tc-header">
                        <div class="tc-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <div class="tc-title">Master of Business Administration</div>
                        <div class="tc-subtitle">MBA · Master's Programme</div>
                    </div>
                    <div class="tc-body">
                        <div class="tc-price-row">
                            <div class="tc-price-item">
                                <div class="amount">$325<span style="font-size:1.2rem;font-weight:400;color:var(--muted)">.00</span></div>
                                <div class="label">Per Credit Hour</div>
                            </div>
                            <div class="tc-price-divider"></div>
                            <div class="tc-price-item">
                                <div class="amount">$14,775<span style="font-size:1.2rem;font-weight:400;color:var(--muted)">.00</span></div>
                                <div class="label">Total Tuition</div>
                            </div>
                        </div>
                        <ul class="tc-features">
                            <li><i class="fa-solid fa-check"></i> 45 credits required to graduate</li>
                            <li><i class="fa-solid fa-check"></i> 100% online distance learning</li>
                            <li><i class="fa-solid fa-check"></i> Globally recognised MBA credential</li>
                            <li><i class="fa-solid fa-check"></i> Flexible payment plans available</li>
                            <li><i class="fa-solid fa-check"></i> Scholarship opportunities available</li>
                        </ul>
                        <div class="tc-note"><i class="fa-solid fa-triangle-exclamation"></i> Textbook cost is not included in tuition.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== OTHER FEES ======================== -->
<section class="tf-sec tf-fees-section" id="sec-fees">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow"><i class="fa-solid fa-receipt fa-xs"></i> Additional Fees</div>
            <h2 class="tf-sec-title">Other <span>Applicable Fees</span></h2>
            <p class="tf-sec-desc mx-auto">Supplementary fees applicable to specific services and circumstances during your enrolment.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.03s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(39,81,96,.1);color:var(--pri)"><i class="fa-solid fa-file-pen"></i></div>
                    <div class="fic-body"><h6>Registration Fee</h6><p>Non-refundable as per refund policy</p></div>
                    <div class="fic-price">$150</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.06s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(212,175,55,.15);color:#b8922a"><i class="fa-solid fa-award"></i></div>
                    <div class="fic-body"><h6>Graduation Fee</h6><p>Non-refundable processing fee</p></div>
                    <div class="fic-price">$125</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.09s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(74,124,153,.12);color:#3a7a96"><i class="fa-solid fa-laptop"></i></div>
                    <div class="fic-body"><h6>Technology Fee</h6><p>Per enrolment period</p></div>
                    <div class="fic-price">$27</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.12s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-rotate"></i></div>
                    <div class="fic-body"><h6>Course Re-Entry</h6><p>Additional tuition fee may apply</p></div>
                    <div class="fic-price">$35</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.15s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(133,35,65,.09);color:var(--sec)"><i class="fa-solid fa-money-check"></i></div>
                    <div class="fic-body"><h6>Returned Checks</h6><p>Per returned check incident</p></div>
                    <div class="fic-price">$35</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.18s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(46,139,87,.1);color:#2e8b57"><i class="fa-solid fa-shuffle"></i></div>
                    <div class="fic-body"><h6>Transfer Credit</h6><p>Per credit transfer evaluation</p></div>
                    <div class="fic-price">$150</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.21s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(39,81,96,.08);color:var(--pri)"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="fic-body"><h6>Official Transcript</h6><p>First one is free of charge</p></div>
                    <div class="fic-price">$25</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.24s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(212,175,55,.13);color:#b8922a"><i class="fa-solid fa-book-open"></i></div>
                    <div class="fic-body"><h6>Library Fee</h6><p>Per enrolment period</p></div>
                    <div class="fic-price">$5</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.27s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(133,35,65,.09);color:var(--sec)"><i class="fa-solid fa-clock"></i></div>
                    <div class="fic-body"><h6>Late Payment Fee</h6><p>Applied to overdue balances</p></div>
                    <div class="fic-price">$35</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.3s">
                <div class="tf-fee-item-card">
                    <div class="fic-icon" style="background:rgba(102,83,181,.1);color:#5044a0"><i class="fa-solid fa-file-signature"></i></div>
                    <div class="fic-body"><h6>Withdrawal Processing</h6><p>Per withdrawal request</p></div>
                    <div class="fic-price">$35</div>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="fees-notes reveal mt-2">
            <h6><i class="fa-solid fa-circle-info me-2" style="color:var(--gold)"></i>Important Notes</h6>
            <ul>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Textbook cost is <strong>not included</strong> in the tuition.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Students must allow <strong>two weeks</strong> for processing receipts requested by mail or fax.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Tuition is <strong>subject to change</strong> without prior notice.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>The first official transcript is provided <strong>free of charge</strong>.</li>
            </ul>
        </div>

        <!-- Payment Methods Strip -->
        <div class="payment-strip reveal">
            <h6><i class="fa-solid fa-credit-card me-2"></i>Accepted Payment Methods</h6>
            <div class="pay-methods">
                <div class="pay-tag"><i class="fa-brands fa-cc-visa"></i> Visa</div>
                <div class="pay-tag"><i class="fa-brands fa-cc-mastercard"></i> MasterCard</div>
                <div class="pay-tag"><i class="fa-brands fa-paypal"></i> PayPal</div>
                <div class="pay-tag"><i class="fa-solid fa-building-columns"></i> Bank Wire</div>
                <div class="pay-tag"><i class="fa-solid fa-money-check"></i> Check</div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== PAYMENT OPTIONS ======================== -->
<section class="tf-sec payment-section" id="sec-payment">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow"><i class="fa-solid fa-wallet fa-xs"></i> Payment Options</div>
            <h2 class="tf-sec-title">Flexible <span>Payment Options</span></h2>
            <p class="tf-sec-desc mx-auto">Students have the option to arrange payment in the way that best suits their financial situation.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.05s">
                <div class="pay-option-card" data-num="01">
                    <div class="poc-num">01</div>
                    <h5>Full Payment Upfront</h5>
                    <p>Make a full payment at the time of signing the enrollment agreement. Simple, straightforward, and no further payments required.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.1s">
                <div class="pay-option-card" data-num="02">
                    <div class="poc-num">02</div>
                    <h5>Registration + Balance Before Start</h5>
                    <p>Pay the registration fee when signing the enrollment agreement, with the remaining balance paid in full prior to your start date.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 reveal" style="transition-delay:.15s">
                <div class="pay-option-card" data-num="03">
                    <div class="poc-num">03</div>
                    <h5>Registration + Graduation Payment Plan</h5>
                    <p>Pay the registration fee upon enrollment, then pay the remaining balance prior to graduation through an approved payment plan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== SCHOLARSHIP ======================== -->
<section class="tf-sec tf-scholarship-section" id="sec-scholarship">
    <div class="tf-hero-grid"></div>
    <div class="tf-hero-orb tf-o1" style="opacity:.6"></div>
    <div class="tf-hero-orb tf-o2" style="opacity:.6"></div>

    <div class="container" style="position:relative;z-index:5">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--gold-l)"><i class="fa-solid fa-medal fa-xs"></i> Financial Support</div>
            <h2 class="tf-sec-title" style="color:#fff">Scholarship <span style="color:var(--gold-l)">Opportunities</span></h2>
            <p class="tf-sec-desc" style="color:rgba(255,255,255,.6);margin:0 auto">Scholarships are provided to support students' education. This "gift money" does not need to be repaid.</p>
        </div>

        <div class="row g-4 mb-4">
            <!-- About Scholarships -->
            <div class="col-lg-5 reveal-l">
                <div class="schol-intro-card h-100">
                    <h3><i class="fa-solid fa-hand-holding-heart me-2" style="color:var(--gold-l)"></i>About Our Scholarships</h3>
                    <p>Scholarships at World Academy come from internal and external civic organisations and foundations, and are based on:</p>
                    <ul style="list-style:none;padding:0;margin:1.25rem 0 0;">
                        <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.08);font-size:.88rem;color:rgba(255,255,255,.65);"><span style="color:var(--gold-l)"><i class="fa-solid fa-check-circle"></i></span>Student academic interests</li>
                        <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.08);font-size:.88rem;color:rgba(255,255,255,.65);"><span style="color:var(--gold-l)"><i class="fa-solid fa-check-circle"></i></span>Financial hardship circumstances</li>
                        <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.08);font-size:.88rem;color:rgba(255,255,255,.65);"><span style="color:var(--gold-l)"><i class="fa-solid fa-check-circle"></i></span>Outstanding academic records</li>
                        <li style="display:flex;gap:10px;padding:8px 0;font-size:.88rem;color:rgba(255,255,255,.65);"><span style="color:var(--gold-l)"><i class="fa-solid fa-check-circle"></i></span>Parents' or self-employment status</li>
                    </ul>

                    <div class="deadline-cards">
                        <div class="deadline-card">
                            <div class="dl-date">July 15</div>
                            <div class="dl-term">Fall Entry Deadline</div>
                        </div>
                        <div class="deadline-card">
                            <div class="dl-date">Dec 15</div>
                            <div class="dl-term">Spring Entry Deadline</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cyber Scholarship Card -->
            <div class="col-lg-7 reveal-r">
                <div class="schol-cyber-card h-100">
                    <div class="cyber-icon"><i class="fa-solid fa-laptop-code"></i></div>
                    <h3>Cyber Technology Scholarship</h3>
                    <p>The university offers an institutional scholarship based on financial need and availability of funds. This income-based scholarship is awarded annually to help students acquire technological resources.</p>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:.9rem 1rem;">
                                <div style="font-size:.7rem;letter-spacing:1px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:3px;">Covers</div>
                                <div style="font-size:.88rem;color:rgba(255,255,255,.7);line-height:1.5;">Computer, laptop &amp; software resources</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:.9rem 1rem;">
                                <div style="font-size:.7rem;letter-spacing:1px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:3px;">Required GPA</div>
                                <div style="font-size:.88rem;color:rgba(255,255,255,.7);line-height:1.5;">3.0 or higher — renewed annually</div>
                            </div>
                        </div>
                    </div>
                    <p>Eligible students must demonstrate financial need, maintain a 3.0+ GPA, submit proof of income for the most recent calendar year, and write an essay on how the funds will assist in degree completion.</p>
                    <div class="schol-amount">
                        <div class="sa-num">$700</div>
                        <div class="sa-lbl">Annual scholarship award<br>Renewable each year by application</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Steps -->
        <div class="schol-steps-wrap reveal">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--rad-xl);padding:2.25rem;">
                        <div class="schol-steps-title"><i class="fa-solid fa-map-pin"></i> Scholarship Application Process</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="schol-step">
                                    <div class="ss-num">01</div>
                                    <div class="ss-body"><h6>Download the Application</h6><p>Go to the university website and download the official scholarship application form.</p></div>
                                </div>
                                <div class="schol-step">
                                    <div class="ss-num">02</div>
                                    <div class="ss-body"><h6>Complete &amp; Attach Documents</h6><p>Fill out your application truthfully and attach proof of eligibility and any supporting documentation.</p></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="schol-step">
                                    <div class="ss-num">03</div>
                                    <div class="ss-body"><h6>University Review (2 Weeks)</h6><p>The university will review your application within two weeks and respond with a decision or request further documentation.</p></div>
                                </div>
                                <div class="schol-step">
                                    <div class="ss-num">04</div>
                                    <div class="ss-body"><h6>Sign Approval Letter</h6><p>Students notified via email must sign the scholarship approval letter within <strong style="color:var(--gold-l)">five business days</strong>. Failure to return it transfers the offer to the next applicant.</p></div>
                                </div>
                            </div>
                        </div>
                        <div style="background:rgba(133,35,65,.2);border:1px solid rgba(133,35,65,.3);border-radius:10px;padding:1rem 1.25rem;margin-top:1rem;display:flex;gap:.75rem;align-items:flex-start;">
                            <i class="fa-solid fa-rotate" style="color:#e87a9a;margin-top:2px;flex-shrink:0;"></i>
                            <p style="margin:0;font-size:.87rem;color:rgba(255,255,255,.7);line-height:1.65;"><strong style="color:#fff">Withdrawal &amp; Re-entry:</strong> Scholarship recipients who withdraw will forfeit any undisbursed funds earned prior to withdrawal. If students re-enter a programme, they must re-apply for the scholarship.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== PAYMENT PLANS ======================== -->
<section class="tf-sec tf-plan-section" id="sec-plan">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow"><i class="fa-solid fa-calendar-check fa-xs"></i> Financial Assistance</div>
            <h2 class="tf-sec-title">Payment Plans &amp; <span>Financial Assistance</span></h2>
            <p class="tf-sec-desc mx-auto">Flexible, interest-free payment plans available to students who prefer to pay out of pocket.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-7 reveal-l">
                <div class="tf-plan-card h-100">
                    <div class="tf-plan-card-head">
                        <div class="plan-icon pi-teal"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <div>
                            <h4>University Payment Plans</h4>
                            <p>Personalised financial evaluation for each student</p>
                        </div>
                    </div>
                    <div class="tf-plan-card-body">
                        <p>Payment plans are discussed during meetings where the student is evaluated privately and impartially to determine the amount that they and their family can be expected to contribute to their education.</p>
                        <p style="margin-top:.75rem">This amount is then compared to the associated cost of education including tuition, fees, housing, meals, transportation, certain living expenses, books, and supplies.</p>
                        <div class="plan-highlight"><i class="fa-solid fa-circle-check"></i> Payment arrangements must be made prior to the start of the term/semester — your first payment must be made before the term begins.</div>
                        <div class="plan-highlight" style="margin-top:.75rem;background:linear-gradient(135deg,rgba(212,175,55,.06),rgba(212,175,55,.02));border-color:rgba(212,175,55,.2);color:#7a600a;"><i class="fa-solid fa-percentage" style="color:var(--gold)"></i> The University does <strong>not</strong> charge interest rates on its payment plan.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 reveal-r">
                <div class="tf-plan-card h-100">
                    <div class="tf-plan-card-head">
                        <div class="plan-icon pi-gold"><i class="fa-solid fa-calendar-days"></i></div>
                        <div>
                            <h4>Plan at a Glance</h4>
                            <p>Key facts about payment plans</p>
                        </div>
                    </div>
                    <div class="tf-plan-card-body">
                        <ul style="list-style:none;padding:0;margin:0;">
                            <li style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(0,0,0,.06);font-size:.9rem;color:#445;align-items:flex-start;">
                                <i class="fa-solid fa-circle-check" style="color:var(--pri);margin-top:2px;"></i>
                                <span>Available to all students who prefer to pay out of pocket</span>
                            </li>
                            <li style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(0,0,0,.06);font-size:.9rem;color:#445;align-items:flex-start;">
                                <i class="fa-solid fa-circle-check" style="color:var(--pri);margin-top:2px;"></i>
                                <span>Private and impartial financial evaluation session</span>
                            </li>
                            <li style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(0,0,0,.06);font-size:.9rem;color:#445;align-items:flex-start;">
                                <i class="fa-solid fa-circle-check" style="color:var(--pri);margin-top:2px;"></i>
                                <span><strong>0% interest rate</strong> — no hidden charges on payment plans</span>
                            </li>
                            <li style="display:flex;gap:12px;padding:12px 0;font-size:.9rem;color:#445;align-items:flex-start;">
                                <i class="fa-solid fa-circle-check" style="color:var(--pri);margin-top:2px;"></i>
                                <span>First payment must be made <strong>before the term starts</strong></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== CANCELLATION & REFUND ======================== -->
<section class="tf-sec tf-refund-section" id="sec-refund">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <div class="tf-eyebrow"><i class="fa-solid fa-rotate-left fa-xs"></i> Cancellation &amp; Refund</div>
            <h2 class="tf-sec-title">Cancellation &amp; <span>Refund Policy</span></h2>
            <p class="tf-sec-desc mx-auto">If you need to cancel your enrollment before or after classes begin, notify World Academy in person, by email, certified mail, or termination.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 reveal-l">
                <div style="background:var(--bg);border-radius:var(--rad-xl);padding:2.25rem;border:1px solid rgba(0,0,0,.05);">
                    <h5 style="font-family:'Outfit',sans-serif;font-weight:700;color:#1a2d3a;margin:0 0 1.5rem;display:flex;align-items:center;gap:8px;"><i class="fa-solid fa-list-ol" style="color:var(--pri)"></i> Refund Policy Steps</h5>

                    <div class="tf-refund-step">
                        <div class="rs-num">01</div>
                        <div class="rs-body">
                            <h6>Method of Cancellation</h6>
                            <p>Cancellation can be made in person, by electronic mail, certified mail, or by termination. It is effective on the student's last date of attendance or written notice.</p>
                        </div>
                    </div>
                    <div class="tf-refund-step">
                        <div class="rs-num">02</div>
                        <div class="rs-body">
                            <h6>Full Refund — School Rejects or 3-Day Window</h6>
                            <p>All monies will be refunded if the school does not accept the applicant, or if the student cancels within <strong>three (3) business days</strong> after signing the enrollment agreement and making the initial payment.</p>
                        </div>
                    </div>
                    <div class="tf-refund-step">
                        <div class="rs-num">03</div>
                        <div class="rs-body">
                            <h6>After 3 Days — Before First Class</h6>
                            <p>Cancellation after the third business day but before the first class results in a refund of all monies paid, <strong>except for the registration fee</strong> (not to exceed $500.00).</p>
                        </div>
                    </div>
                    <div class="tf-refund-step">
                        <div class="rs-num">04</div>
                        <div class="rs-body">
                            <h6>Drop/Add Period (First Week)</h6>
                            <p>The drop/add period is the <strong>first week of classes</strong>. If the student withdraws on or during this week, all tuition and fees except the registration fee will be refunded. There will be <strong>no refund after the drop/add week</strong>.</p>
                        </div>
                    </div>
                    <div class="tf-refund-step">
                        <div class="rs-num">05</div>
                        <div class="rs-body">
                            <h6>Termination Date &amp; Calculation</h6>
                            <p>The student's <strong>last actual attendance</strong> will be used to calculate the refund due to them.</p>
                        </div>
                    </div>
                    <div class="tf-refund-step">
                        <div class="rs-num">06</div>
                        <div class="rs-body">
                            <h6>Refund Processing Time</h6>
                            <p>Refunds will be processed within <strong>30 days</strong> of termination of student enrollment or receipt of a cancellation notice from the student.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 reveal-r">
                <div class="d-flex flex-column gap-3 h-100">
                    <div class="refund-callout rc-warn">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <p><strong>Important:</strong> The registration fee is non-refundable in all cases (and not to exceed $500 for pre-class cancellations).</p>
                    </div>
                    <div class="refund-callout rc-gold">
                        <i class="fa-solid fa-calendar-xmark"></i>
                        <p><strong>No Refund After Drop/Add:</strong> There will be no refund after the first week of classes has passed.</p>
                    </div>
                    <div class="refund-callout rc-info">
                        <i class="fa-solid fa-envelope"></i>
                        <p>The cancellation is effective on the date the notice is <strong>postmarked</strong> if sent by mail.</p>
                    </div>
                    <div class="refund-callout rc-info">
                        <i class="fa-solid fa-clock"></i>
                        <p>Refunds are processed within <strong>30 days</strong> from the date of cancellation notice or termination of enrollment.</p>
                    </div>
                    <div style="background:linear-gradient(135deg,var(--pri-d),var(--pri));border-radius:var(--rad-lg);padding:1.75rem;color:#fff;margin-top:auto;">
                        <h6 style="font-family:'Outfit',sans-serif;font-weight:700;font-size:1rem;margin:0 0 .5rem;"><i class="fa-solid fa-headset me-2" style="color:var(--gold-l)"></i>Have Questions?</h6>
                        <p style="font-size:.85rem;color:rgba(255,255,255,.65);line-height:1.7;margin:0 0 1rem;">Our admissions agents are available to discuss payment arrangements and answer any questions about fees and refunds.</p>
                        <a href="/contact" style="display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:8px;padding:.6rem 1.1rem;font-size:.83rem;font-weight:600;color:#fff;text-decoration:none;transition:var(--tr);">Contact an Advisor <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== CTA ======================== -->
<section class="tf-cta-sec" id="sec-cta">
    <div class="tf-hero-grid" style="opacity:.3;"></div>
    <div class="tf-cta-orb cta-tf-o1"></div>
    <div class="tf-cta-orb cta-tf-o2"></div>
    <div class="cta-inner reveal">
        <div class="tf-eyebrow justify-content-center mx-auto d-inline-flex" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--gold-l);margin-bottom:1rem;"><i class="fa-solid fa-rocket fa-xs"></i> Ready to Invest in Your Future?</div>
        <h2>Start Your Application Today</h2>
        <p>Speak with our admissions advisors about tuition options, scholarships, and payment plans tailored to your situation.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="/prospective-student-admission-and-reactivation" class="btn-cta-g"><i class="fa-solid fa-paper-plane"></i> Apply Now</a>
            <a href="/contact" class="btn-cta-o"><i class="fa-solid fa-headset"></i> Speak to an Advisor</a>
        </div>
    </div>
</section>


@push("js")
    <script>
        /* ── Reveal on scroll ── */
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('vis'); io.unobserve(e.target); } });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal,.reveal-l,.reveal-r').forEach(el => io.observe(el));
    </script>
@endpush


@endsection