@extends('components.layouts.home-layout')

@section('content')

<!-- ======================== HERO ======================== -->
<section class="gt-hero" id="gt-top">
    <div class="gt-hero-dots"></div>
    <div class="gt-hero-orb gt-orb-1"></div>
    <div class="gt-hero-orb gt-orb-2"></div>
    <div class="gt-hero-orb gt-orb-3"></div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <!-- Left text -->
            <div class="col-lg-6">
                <div class="gt-hero-inner">
                    <div class="gt-hero-chip"><span class="gt-dot"></span> Existing Students</div>
                    <h1 class="gt-hero-h1">Grades &amp;<br><em>Transcripts</em></h1>
                    <p class="gt-hero-desc">Your academic record is maintained permanently by the Student Records Office. Access your grades, understand quality points, and request official transcripts with ease.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#gt-grading" class="gt-hero-btn-pri"><i class="fa-solid fa-table-cells"></i> Grading System</a>
                        <a href="#gt-request" class="gt-hero-btn-sec"><i class="fa-solid fa-file-lines"></i> Request Transcript</a>
                    </div>
                </div>
            </div>
            <!-- Right: grade preview -->
            <div class="col-lg-5 offset-lg-1">
                <div class="gt-hero-vis gt-reveal-r">
                    <div class="gt-hero-grade-preview">
                        <div class="gt-hgp-title"><i class="fa-solid fa-chart-bar"></i> Grade Scale Preview</div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-ex">A+</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Excellent</div><div class="gt-gr-range">95–100%</div></div>
                            <div class="gt-gr-pts">4.0</div>
                        </div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-a">A</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Superior</div><div class="gt-gr-range">90–94%</div></div>
                            <div class="gt-gr-pts">3.75</div>
                        </div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-bp">B+</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Above Average</div><div class="gt-gr-range">85–89%</div></div>
                            <div class="gt-gr-pts">3.5</div>
                        </div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-b">B</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Min CGPA — Graduate</div><div class="gt-gr-range">80–84%</div></div>
                            <div class="gt-gr-pts">3.0</div>
                        </div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-cp">C+</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Min CGPA — Undergraduate</div><div class="gt-gr-range">75–79%</div></div>
                            <div class="gt-gr-pts">2.5</div>
                        </div>
                        <div class="gt-grade-row">
                            <div class="gt-gr-badge gt-gr-b-c">C</div>
                            <div class="gt-gr-info"><div class="gt-gr-def">Satisfactory</div><div class="gt-gr-range">70–74%</div></div>
                            <div class="gt-gr-pts">2.0</div>
                        </div>
                        <div class="gt-gp-divider"></div>
                        <div class="gt-gp-footer">
                            <span>Full table below</span>
                            <strong>14 Grade Codes</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Breadcrumb ── -->
<div class="gt-bc">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center align-items-center">
                <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house fa-xs me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item"><a href="#">Existing Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">Grades &amp; Transcripts</li>
            </ol>
        </nav>
    </div>
</div>


<!-- ======================== OVERVIEW INFO ======================== -->
<section class="gt-sec gt-overview-sec" id="gt-overview">
    <div class="container">
        <div class="text-center mb-5 gt-reveal">
            <div class="gt-eyebrow"><i class="fa-solid fa-folder-open fa-xs"></i> Academic Records</div>
            <h2 class="gt-sec-title">Your Records, <span>Secured for Life</span></h2>
            <p class="gt-sec-desc mx-auto">World Academy maintains your academic history with care. Here's how your exam records and transcripts are kept, accessed, and processed.</p>
        </div>

        <!-- 3 info cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4 gt-reveal" style="transition-delay:.05s">
                <div class="gt-info-card gt-ic-teal">
                    <div class="gt-ic-icon gt-ici-teal"><i class="fa-solid fa-file-shield"></i></div>
                    <h4>Exam Record Retention</h4>
                    <p>Original copies of students' exam records are kept in their respective education files for the duration of enrollment and for the next <strong>three years</strong> after their last attendance.</p>
                    <div class="gt-info-highlight gt-ih-teal"><i class="fa-solid fa-circle-info"></i> Permanent records of all students are retained at the university indefinitely.</div>
                </div>
            </div>
            <div class="col-md-4 gt-reveal" style="transition-delay:.1s">
                <div class="gt-info-card gt-ic-gold">
                    <div class="gt-ic-icon gt-ici-gold"><i class="fa-solid fa-scroll"></i></div>
                    <h4>Transcripts</h4>
                    <p>Transcripts are maintained by the <strong>Student Records Office</strong> and kept indefinitely. They can be accessed upon written request. Official transcripts and diplomas require a <strong>three-business-day</strong> waiting period for delivery.</p>
                    <div class="gt-info-highlight gt-ih-gold"><i class="fa-solid fa-clock"></i> 3 business days for official transcripts &amp; diplomas.</div>
                </div>
            </div>
            <div class="col-md-4 gt-reveal" style="transition-delay:.15s">
                <div class="gt-info-card gt-ic-rose">
                    <div class="gt-ic-icon gt-ici-rose"><i class="fa-solid fa-receipt"></i></div>
                    <h4>Processing &amp; Fees</h4>
                    <p>Students requesting additional copies must pay a <strong>processing fee</strong> for each copy. After showing a payment receipt from the Accounts Office, the Registrar will prepare the requested documents.</p>
                    <div class="gt-info-highlight gt-ih-rose"><i class="fa-solid fa-triangle-exclamation"></i> Any outstanding balances must be settled before processing begins.</div>
                </div>
            </div>
        </div>

        <!-- Policy Timeline -->
        <div class="row align-items-start g-5 gt-policy-timeline">
            <div class="col-lg-6 gt-reveal-l">
                <div class="gt-eyebrow"><i class="fa-solid fa-list-check fa-xs"></i> Document Request Process</div>
                <h3 class="gt-sec-title" style="font-size:1.65rem;">How Record Requests<br><span>Are Handled</span></h3>
                <div class="gt-pt-row">
                    <div class="gt-pt-num">01</div>
                    <div class="gt-pt-body">
                        <h6>Written Request Submission</h6>
                        <p>Students must submit a written request to the Student Records Office to initiate any official document retrieval.</p>
                    </div>
                </div>
                <div class="gt-pt-row">
                    <div class="gt-pt-num">02</div>
                    <div class="gt-pt-body">
                        <h6>Payment to Accounts Office</h6>
                        <p>A processing fee is required for each additional copy of a document. Students must obtain a payment receipt from the Accounts Office.</p>
                    </div>
                </div>
                <div class="gt-pt-row">
                    <div class="gt-pt-num">03</div>
                    <div class="gt-pt-body">
                        <h6>Receipt Presented to Registrar</h6>
                        <p>Once payment is received and the receipt is presented, the Registrar begins preparing the requested documents.</p>
                    </div>
                </div>
                <div class="gt-pt-row">
                    <div class="gt-pt-num">04</div>
                    <div class="gt-pt-body">
                        <h6>3-Business-Day Processing</h6>
                        <p>Official transcripts and diplomas require a three-business-day waiting period before delivery or pickup.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 gt-reveal-r">
                <div class="d-flex flex-column gap-3">
                    <div class="gt-callout gt-call-info">
                        <i class="fa-solid fa-circle-info"></i>
                        <p><strong>No processing until payment is received.</strong> Processing of documents will not begin until payment is confirmed. Any outstanding balances must be settled before any document request can be processed.</p>
                    </div>
                    <div class="gt-callout gt-call-gold">
                        <i class="fa-solid fa-star"></i>
                        <p><strong>Grades are posted permanently.</strong> Grades are posted to the student's academic record, which is kept permanently at the university — accessible at any future point via written request.</p>
                    </div>
                    <div class="gt-callout gt-call-warn">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <p><strong>Faculty evaluation per course.</strong> Faculty members will provide students with an individual evaluation of performance for each course based on written tests, term papers, and projects as indicated on the course syllabus.</p>
                    </div>
                    <!-- Contact office card -->
                    <div style="background:var(--gt-bg);border-radius:var(--gt-rad-lg);padding:1.5rem;border:1px solid rgba(0,0,0,.06);">
                        <h6 style="font-family:'Outfit',sans-serif;font-weight:700;font-size:.95rem;color:#1a2d3a;margin:0 0 .75rem;"><i class="fa-solid fa-building-columns me-2" style="color:var(--gt-pri)"></i>Student Records Office</h6>
                        <p style="font-size:.88rem;color:var(--gt-muted);line-height:1.75;margin:0;">For transcript requests, grade queries, and document processing, contact the Student Records Office directly. All requests must be made in writing for official processing.</p>
                        <a href="/contact" style="display:inline-flex;align-items:center;gap:6px;margin-top:1rem;font-size:.83rem;font-weight:700;color:var(--gt-pri);text-decoration:none;">Contact Us <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== GRADING SYSTEM ======================== -->
<section class="gt-sec gt-grading-sec" id="gt-grading">
    <div class="gt-hero-dots"></div>
    <div class="gt-grading-orb-a"></div>
    <div class="gt-grading-orb-b"></div>
    <div class="container gt-grading-inner">
        <div class="text-center mb-5 gt-reveal">
            <div class="gt-eyebrow" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:var(--gt-gold-l);">
                <i class="fa-solid fa-star-half-stroke fa-xs"></i> Grading System
            </div>
            <h2 class="gt-sec-title" style="color:#fff;">Understanding Your <span style="color:var(--gt-gold-l);">Grade Scale</span></h2>
            <p class="gt-sec-desc mx-auto" style="color:rgba(255,255,255,.58);">Grades are based on the quality of work shown through written tests, term papers, and projects. Faculty members provide individual evaluations for each course.</p>
        </div>

        <div class="row g-4 align-items-start">
            <!-- Grade Table -->
            <div class="col-lg-8 gt-reveal-l">
                <div class="gt-grade-table-wrap">
                    <table class="gt-grade-table" id="gt-grade-table">
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Quality Points</th>
                                <th>Definition</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-aplus">A+</span></td>
                                <td><span class="gt-tbl-pts">4.0</span></td>
                                <td>
                                    <div class="gt-tbl-def">Excellent</div>
                                    <span class="gt-tbl-range">95–100%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-a">A</span></td>
                                <td><span class="gt-tbl-pts">3.75</span></td>
                                <td>
                                    <div class="gt-tbl-def">Superior</div>
                                    <span class="gt-tbl-range">90–94%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-bplus">B+</span></td>
                                <td><span class="gt-tbl-pts">3.5</span></td>
                                <td>
                                    <div class="gt-tbl-def">Above Average</div>
                                    <span class="gt-tbl-range">85–89%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-b">B</span></td>
                                <td><span class="gt-tbl-pts">3.0</span></td>
                                <td>
                                    <div class="gt-tbl-def">Average — <strong style="color:var(--gt-gold-l);font-size:.8rem;">Min CGPA for Graduate</strong></div>
                                    <span class="gt-tbl-range">80–84%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-cplus">C+</span></td>
                                <td><span class="gt-tbl-pts">2.5</span></td>
                                <td>
                                    <div class="gt-tbl-def">Satisfactory — <strong style="color:#b5a8f5;font-size:.8rem;">Min CGPA for Undergraduate</strong></div>
                                    <span class="gt-tbl-range">75–79%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-c">C</span></td>
                                <td><span class="gt-tbl-pts">2.0</span></td>
                                <td>
                                    <div class="gt-tbl-def">Passing</div>
                                    <span class="gt-tbl-range">70–74%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-dplus">D+</span></td>
                                <td><span class="gt-tbl-pts">1.5</span></td>
                                <td>
                                    <div class="gt-tbl-def">Below Average</div>
                                    <span class="gt-tbl-range">65–69%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-d">D</span></td>
                                <td><span class="gt-tbl-pts">1.0</span></td>
                                <td>
                                    <div class="gt-tbl-def">Poor</div>
                                    <span class="gt-tbl-range">60–64%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-f">F</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td>
                                    <div class="gt-tbl-def">Fail</div>
                                    <span class="gt-tbl-range">Below 60%</span>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">I</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Incomplete</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">P</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Pass</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">W</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Withdrawal</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">X</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Ongoing</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">NR</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Grade Not Reported</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">WF</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Withdrawal after 60% course completion</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">T</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Transfer</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">NP</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">No Pass</div></td>
                            </tr>
                            <tr>
                                <td><span class="gt-tbl-badge gt-tb-spl">R</span></td>
                                <td><span class="gt-tbl-pts gt-tbl-pts-zero">0</span></td>
                                <td><div class="gt-tbl-def">Repeat</div></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Legend -->
                <div class="gt-legend-strip mt-3 gt-reveal">
                    <div class="gt-legend-chip"><span class="gt-lc-dot gt-lc-pass"></span> Min Graduate CGPA: 3.0 (B)</div>
                    <div class="gt-legend-chip"><span class="gt-lc-dot gt-lc-min-u"></span> Min Undergrad CGPA: 2.5 (C+)</div>
                    <div class="gt-legend-chip"><span class="gt-lc-dot gt-lc-fail"></span> Fail: below 60%</div>
                    <div class="gt-legend-chip"><span class="gt-lc-dot gt-lc-spl"></span> Special Codes: no quality points</div>
                </div>
            </div>

            <!-- Info panel -->
            <div class="col-lg-4 gt-grading-info-panel gt-reveal-r">
                <div class="gt-gip-card">
                    <h5><i class="fa-solid fa-circle-info"></i> How Grades Are Determined</h5>
                    <p>Grades are based on the quality of work demonstrated through written tests, term papers, and projects as indicated on each course syllabus. Faculty will provide an individual evaluation for each course.</p>
                    <div class="gt-gip-highlight">
                        <i class="fa-solid fa-database"></i>
                        <p>Grades are posted to the student's <strong>academic record</strong>, which is kept <strong>permanently</strong>.</p>
                    </div>
                </div>

                <div class="gt-gip-card">
                    <h5><i class="fa-solid fa-chart-line"></i> CGPA Requirements</h5>
                    <p>Minimum cumulative GPA standards must be maintained to remain in good academic standing:</p>
                    <div class="gt-cgpa-badges">
                        <div class="gt-cgpa-badge">
                            <span class="gt-cgpa-prog">Graduate Programs (DBA / MBA)</span>
                            <span class="gt-cgpa-val">3.0</span>
                        </div>
                        <div class="gt-cgpa-badge">
                            <span class="gt-cgpa-prog">Undergraduate Programs</span>
                            <span class="gt-cgpa-val">2.5</span>
                        </div>
                    </div>
                </div>

                <div class="gt-gip-card">
                    <h5><i class="fa-solid fa-circle-exclamation"></i> Special Grade Codes</h5>
                    <p>Codes such as <strong style="color:rgba(255,255,255,.85);">I (Incomplete)</strong>, <strong style="color:rgba(255,255,255,.85);">W (Withdrawal)</strong>, <strong style="color:rgba(255,255,255,.85);">WF (Withdrawal after 60%)</strong>, and <strong style="color:rgba(255,255,255,.85);">NR (Not Reported)</strong> carry zero quality points and may affect academic standing. Speak to your academic advisor for guidance.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== HOW TO REQUEST ======================== -->
<section class="gt-sec gt-request-sec" id="gt-request">
    <div class="container">
        <div class="text-center mb-5 gt-reveal">
            <div class="gt-eyebrow"><i class="fa-solid fa-paper-plane fa-xs"></i> Transcript Requests</div>
            <h2 class="gt-sec-title">How to Request<br><span>Official Documents</span></h2>
            <p class="gt-sec-desc mx-auto">Follow these steps to request your official transcript, diploma, or any other academic record from the Student Records Office.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 gt-reveal" style="transition-delay:.05s">
                <div class="gt-request-step" data-step="01">
                    <div class="gt-rs-num">01</div>
                    <h5>Submit Written Request</h5>
                    <p>Send a written request to the Student Records Office stating the type of document(s) you need and the number of copies.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 gt-reveal" style="transition-delay:.1s">
                <div class="gt-request-step" data-step="02">
                    <div class="gt-rs-num">02</div>
                    <h5>Pay at Accounts Office</h5>
                    <p>Visit the Accounts Office to pay the applicable processing fee for each additional copy of your requested document.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 gt-reveal" style="transition-delay:.15s">
                <div class="gt-request-step" data-step="03">
                    <div class="gt-rs-num">03</div>
                    <h5>Present Payment Receipt</h5>
                    <p>Bring your payment receipt from the Accounts Office to the Registrar. Document preparation will not start without it.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 gt-reveal" style="transition-delay:.2s">
                <div class="gt-request-step" data-step="04">
                    <div class="gt-rs-num">04</div>
                    <h5>Receive Your Documents</h5>
                    <p>Official transcripts and diplomas are ready within three business days. Pick up or receive delivery as arranged.</p>
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="gt-req-note gt-reveal mt-4">
            <h6><i class="fa-solid fa-circle-info me-2" style="color:var(--gt-gold)"></i>Important Notes on Document Requests</h6>
            <ul>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Processing of documents will <strong>not begin</strong> until payment is received in full.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Any <strong>outstanding balances</strong> must be settled before a document request can be processed.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Official transcripts and diplomas require a <strong>three-business-day</strong> waiting period for delivery.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Transcripts are maintained by the Student Records Office and kept <strong>indefinitely</strong> — they can be accessed upon written request at any time.</li>
                <li><i class="fa-solid fa-circle fa-2xs"></i>Permanent records of all students are retained at the university.</li>
            </ul>
        </div>
    </div>
</section>


<!-- ======================== CTA ======================== -->
<section class="gt-cta-sec">
    <div class="gt-cta-orb gt-cta-orb-1"></div>
    <div class="gt-cta-orb gt-cta-orb-2"></div>
    <div class="container">
        <div class="gt-cta-inner">
            <div class="gt-eyebrow" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--gt-gold-l);margin-bottom:1rem;">
                <i class="fa-solid fa-envelope fa-xs"></i> Need Help?
            </div>
            <h2>Have Questions About<br>Your Records?</h2>
            <p>Contact the Student Records Office for all transcript requests, grade enquiries, and academic document processing. We're here to help.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/contact" class="gt-btn-cta-g"><i class="fa-solid fa-envelope"></i> Contact Records Office</a>
                <a href="/prospective-student-admission-and-reactivation" class="gt-btn-cta-o"><i class="fa-solid fa-graduation-cap"></i> Admission Info</a>
            </div>
        </div>
    </div>
</section>


@push("js")

<script>

    /* ── Scroll Reveal ── */
    const gtObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('gt-vis');
                gtObserver.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.gt-reveal, .gt-reveal-l, .gt-reveal-r').forEach(el => gtObserver.observe(el));

    /* ── Table row stagger animation ── */
document.querySelectorAll('#gt-grade-table tbody tr').forEach((row, i) => {
    row.style.opacity = '0';
    row.style.transform = 'translateX(-10px)';
    row.style.transition = `opacity .4s ease ${i * 0.04}s, transform .4s ease ${i * 0.04}s`;
});

const tableObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            document.querySelectorAll('#gt-grade-table tbody tr').forEach(row => {
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            });
            tableObserver.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

const table = document.getElementById('gt-grade-table');
if (table) tableObserver.observe(table);

</script>
    
@endpush

@endsection