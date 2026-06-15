@extends('components.layouts.home-layout')

@section('content')

<!-- ======================== HERO ======================== -->
<section class="sap-hero" id="sap-top">
    <div class="sap-hero-dots"></div>
    <div class="sap-hero-orb sap-o1"></div>
    <div class="sap-hero-orb sap-o2"></div>
    <div class="sap-hero-orb sap-o3"></div>
    <div class="sap-hero-orb sap-o4"></div>

    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="sap-hero-inner">
                    <div class="sap-hero-chip"><span class="sap-dot"></span> Existing Students</div>
                    <h1 class="sap-hero-h1">Satisfactory<br><em>Academic Progress</em></h1>
                    <p class="sap-hero-desc">All students must maintain satisfactory academic progress to remain enrolled. SAP is measured through your cumulative GPA and your rate of progression toward program completion.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#sap-criteria" class="sap-btn-pri"><i class="fa-solid fa-chart-line"></i> View SAP Criteria</a>
                        <a href="#sap-cog" class="sap-btn-sec"><i class="fa-solid fa-file-pen"></i> Grade Change Policy</a>
                    </div>
                    
                </div>
            </div>
            <!-- Right: stat tiles -->
            <div class="col-lg-5 offset-lg-1">
                <div class="sap-hero-vis sap-reveal-r">
                    <div class="sap-stat-tiles">
                        <div class="sap-st">
                            <div class="sap-st-val">67<span class="sap-st-unit">%</span></div>
                            <div class="sap-st-lbl">Quantitative Min Completion</div>
                        </div>
                        <div class="sap-st">
                            <div class="sap-st-val">75<span class="sap-st-unit">%</span></div>
                            <div class="sap-st-lbl">Credits by Midpoint</div>
                        </div>
                        <div class="sap-st">
                            <div class="sap-st-val">3.0</div>
                            <div class="sap-st-lbl">Graduate Min CGPA</div>
                        </div>
                        <div class="sap-st">
                            <div class="sap-st-val">2.5</div>
                            <div class="sap-st-lbl">Undergrad Min CGPA</div>
                        </div>
                        <div class="sap-st sap-st-wide" style="background:rgba(212,175,55,.12);border-color:rgba(212,175,55,.25);">
                            <div class="sap-st-val" style="font-size:1.6rem;">30 <span style="font-size:.9rem;color:rgba(255,255,255,.55);">Calendar Days</span></div>
                            <div class="sap-st-lbl">Grade Appeal Deadline</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<div class="sap-bc">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center align-items-center">
                <li class="breadcrumb-item"><a href="/"><i class="fa-solid fa-house fa-xs me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="#">Student</a></li>
                <li class="breadcrumb-item active" aria-current="page">Satisfactory Academic Progress</li>
            </ol>
        </nav>
    </div>
</div>


<!-- ======================== OVERVIEW ======================== -->
<section class="sap-sec sap-overview-sec" id="sap-overview">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7 sap-reveal">
                <div class="sap-eyebrow"><i class="fa-solid fa-gauge-high fa-xs"></i> Academic Standards</div>
                <h2 class="sap-sec-title">What is <span>Satisfactory Academic Progress?</span></h2>
                <p class="sap-intro-lead">All students must maintain satisfactory academic progress to remain enrolled at the university. Satisfactory academic progress is determined by measuring the student's cumulative grade point average (CGPA) and the student's rate of progress toward completion of the academic program.</p>
                <div class="sap-qnav">
                    <a href="#sap-criteria"><i class="fa-solid fa-percent"></i> Quantitative Criteria</a>
                    <a href="#sap-qualitative"><i class="fa-solid fa-star-half-stroke"></i> Qualitative Criteria</a>
                    <a href="#sap-eval"><i class="fa-solid fa-clipboard-check"></i> SAP Evaluation</a>
                    <a href="#sap-mtf"><i class="fa-solid fa-hourglass-half"></i> Timeframe Policy</a>
                    <a href="#sap-cgpa"><i class="fa-solid fa-chart-bar"></i> CGPA Requirements</a>
                    <a href="#sap-cog"><i class="fa-solid fa-file-pen"></i> Change of Grade</a>
                </div>
            </div>
            <div class="col-lg-5 sap-reveal-r">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="sap-crit-card sap-cc-quant">
                            <div class="sap-crit-icon sap-ci-quant"><i class="fa-solid fa-percent"></i></div>
                            <h4>Quantitative</h4>
                            <p>Minimum completion rate of credit hours attempted each semester.</p>
                            <div class="sap-crit-badge sap-cb-quant"><i class="fa-solid fa-greater-than-equal fa-xs"></i> 67% per Term</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="sap-crit-card sap-cc-qual">
                            <div class="sap-crit-icon sap-ci-qual"><i class="fa-solid fa-star-half-stroke"></i></div>
                            <h4>Qualitative</h4>
                            <p>Minimum cumulative GPA and credit completion by midpoint.</p>
                            <div class="sap-crit-badge sap-cb-qual"><i class="fa-solid fa-graduation-cap fa-xs"></i> 3.0 / 2.5 CGPA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== QUANTITATIVE CRITERIA ======================== -->
<section class="sap-sec sap-quant-sec" id="sap-criteria">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 sap-reveal-l">
                <div class="sap-svc-label sap-lbl-quant"><i class="fa-solid fa-percent fa-xs"></i> SAP — Quantitative Criteria</div>
                <h2 class="sap-sec-title" style="font-size:clamp(1.7rem,3vw,2.3rem);">Minimum <span style="color:var(--sap-quant)">Completion Rate</span><br>Standards</h2>
                <p class="sap-sec-desc" style="max-width:100%;margin-bottom:1.5rem;">The quantitative component sets a minimum percentage of progress required for all enrolled courses. To remain in compliance with the SAP Policy, students must successfully complete a minimum percentage of the credit hours attempted each semester.</p>

                <ul class="sap-list">
                    <li>
                        <i class="fa-solid fa-check sap-fi-quant"></i>
                        Successfully complete at least <strong>67%</strong> of credit hours attempted each semester
                    </li>
                    <li>
                        <i class="fa-solid fa-chart-line sap-fi-quant"></i>
                        Credit hour progression evaluated based on the cumulative ratio of earned to attempted credit hours
                    </li>
                    <li>
                        <i class="fa-solid fa-triangle-exclamation sap-fi-quant"></i>
                        Failure to meet standards may result in being placed on <strong>academic probation</strong>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope sap-fi-quant"></i>
                        Students placed on probation will be <strong>notified in writing</strong> and receive academic advising
                    </li>
                </ul>

                <!-- Progress bars -->
                <div class="sap-progress-vis mt-4">
                    <div class="sap-pv-label"><span>Minimum Quantitative Completion</span><span style="color:var(--sap-quant);font-weight:700;">67%</span></div>
                    <div class="sap-pv-bar"><div class="sap-pv-fill sap-fill-67" id="sapBar67"></div></div>
                </div>
                <div class="sap-progress-vis">
                    <div class="sap-pv-label"><span>Credits Completed by Midpoint</span><span style="color:var(--sap-qual);font-weight:700;">75%</span></div>
                    <div class="sap-pv-bar"><div class="sap-pv-fill sap-fill-75" id="sapBar75"></div></div>
                </div>
            </div>

            <div class="col-lg-6 sap-reveal-r">
                <!-- Formula box -->
                <div class="sap-formula-box">
                    <div class="sap-formula-title"><i class="fa-solid fa-calculator me-2"></i>Completion Rate Formula</div>
                    <div class="sap-formula">
                        <div class="sap-f-item">
                            <div class="sap-f-num">Earned</div>
                            <div class="sap-f-label">Credit Hours</div>
                        </div>
                        <div class="sap-f-op">÷</div>
                        <div class="sap-f-item">
                            <div class="sap-f-num">Attempted</div>
                            <div class="sap-f-label">Credit Hours</div>
                        </div>
                        <div class="sap-f-op">=</div>
                        <div class="sap-f-item">
                            <div class="sap-f-num" style="font-size:2.5rem;">≥ 67%</div>
                            <div class="sap-f-label">Required</div>
                        </div>
                    </div>
                    <div class="sap-formula-example">
                        <i class="fa-solid fa-lightbulb me-2" style="color:var(--sap-gold)"></i>
                        <strong>Example:</strong> If a student enrolls in <strong style="color:var(--sap-quant);">12 credit hours</strong>, they must successfully complete a minimum of <strong style="color:var(--sap-quant);">8 credit hours</strong> (12 × 67% = 8) to meet the SAP requirement.
                    </div>
                </div>

                <div class="sap-callout sap-call-blue mt-3">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Credit hour progression is evaluated on a <strong>cumulative basis</strong> — meaning all attempted and earned hours across all terms are considered together, not just the most recent term.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== QUALITATIVE / PROGRAM SAP ======================== -->
<section class="sap-sec" style="background:var(--sap-white);" id="sap-qualitative">
    <div class="container">
        <div class="text-center mb-5 sap-reveal">
            <div class="sap-eyebrow"><i class="fa-solid fa-star-half-stroke fa-xs"></i> SAP — Qualitative Criteria</div>
            <h2 class="sap-sec-title">CGPA &amp; Programme-Level<br><span>Academic Standards</span></h2>
            <p class="sap-sec-desc mx-auto">Academic performance is measured qualitatively through CGPA. Requirements differ by programme level — graduate and undergraduate students must meet distinct minimum standards.</p>
        </div>

        <div class="row g-4 mb-4">
            <!-- Graduate -->
            <div class="col-lg-6 sap-reveal-l">
                <div class="sap-prog-card">
                    <div class="sap-pc-head sap-pch-grad">
                        <div class="sap-pc-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div>
                            <h4>Graduate Programs</h4>
                            <p>MBA · Master's · DBA / Doctoral</p>
                        </div>
                    </div>
                    <div class="sap-pc-body">
                        <div class="sap-pc-stat">
                            <div class="sap-pc-stat-icon sap-psi-grad"><i class="fa-solid fa-chart-bar"></i></div>
                            <div class="sap-pc-stat-info"><div class="sap-pcs-val">3.0</div><div class="sap-pcs-lbl">Minimum CGPA Required</div></div>
                        </div>
                        <div class="sap-pc-stat">
                            <div class="sap-pc-stat-icon sap-psi-grad"><i class="fa-solid fa-percent"></i></div>
                            <div class="sap-pc-stat-info"><div class="sap-pcs-val" style="color:var(--sap-pri)">75%</div><div class="sap-pcs-lbl">Credits completed by midpoint</div></div>
                        </div>
                        <ul class="sap-pc-rules sap-rules-grad">
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Students not meeting criteria placed on academic probation for the current term.</li>
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Probation removed only by achieving CGPA of 3.0 or higher in the following term.</li>
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Students placed on probation notified in writing and receive academic advising.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Undergraduate -->
            <div class="col-lg-6 sap-reveal-r">
                <div class="sap-prog-card">
                    <div class="sap-pc-head sap-pch-ug">
                        <div class="sap-pc-icon"><i class="fa-solid fa-user-graduate"></i></div>
                        <div>
                            <h4>Undergraduate Programs</h4>
                            <p>Bachelor's Degree Programs</p>
                        </div>
                    </div>
                    <div class="sap-pc-body">
                        <div class="sap-pc-stat">
                            <div class="sap-pc-stat-icon sap-psi-ug"><i class="fa-solid fa-chart-bar"></i></div>
                            <div class="sap-pc-stat-info"><div class="sap-pcs-val">2.5</div><div class="sap-pcs-lbl">Minimum CGPA Required</div></div>
                        </div>
                        <div class="sap-pc-stat">
                            <div class="sap-pc-stat-icon sap-psi-ug"><i class="fa-solid fa-percent"></i></div>
                            <div class="sap-pc-stat-info"><div class="sap-pcs-val" style="color:var(--sap-sec)">75%</div><div class="sap-pcs-lbl">Credits completed by midpoint</div></div>
                        </div>
                        <ul class="sap-pc-rules sap-rules-ug">
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Students not meeting criteria placed on academic probation for the current academic term.</li>
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Probation removed only by earning CGPA of 2.5 or higher in the following term.</li>
                            <li><i class="fa-solid fa-circle fa-2xs"></i>Students placed on probation notified in writing and receive academic advising.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doctoral special requirements -->
        <div class="sap-doctoral-alert sap-reveal">
            <div class="sap-da-header">
                <div class="sap-da-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <div>
                    <h5>Doctoral Degree Programme — Special Requirements</h5>
                    <p>Additional rules apply specifically to students enrolled in doctoral degree programs (DBA)</p>
                </div>
            </div>
            <div class="sap-da-grid">
                <div class="sap-da-item">
                    <i class="fa-solid fa-circle-check"></i>
                    Must earn a grade of <strong>"B" or higher</strong> in all courses to be considered passing.
                </div>
                <div class="sap-da-item">
                    <i class="fa-solid fa-rotate"></i>
                    Any course with a grade lower than "B" must be <strong>repeated</strong> to fulfill program requirements.
                </div>
                <div class="sap-da-item">
                    <i class="fa-solid fa-2"></i>
                    Students are permitted to repeat a course a <strong>maximum of two times</strong>.
                </div>
                <div class="sap-da-item">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Failure to earn a passing grade after the second attempt may result in <strong>academic dismissal</strong>.
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== EVALUATION — DARK ======================== -->
<section class="sap-sec sap-eval-sec" id="sap-eval">
    <div class="sap-hero-dots"></div>
    <div class="sap-eval-orb-a"></div>
    <div class="sap-eval-orb-b"></div>
    <div class="container sap-eval-inner">
        <div class="row g-5 align-items-start">
            <!-- Evaluation Steps -->
            <div class="col-lg-6 sap-reveal-l">
                <div class="sap-svc-label sap-lbl-dk"><i class="fa-solid fa-clipboard-check fa-xs"></i> SAP Evaluation</div>
                <h2 class="sap-sec-title sap-reveal" style="color:#fff;font-size:clamp(1.7rem,3vw,2.3rem);">How &amp; When<br><span style="color:var(--sap-gold-l);">SAP Is Evaluated</span></h2>
                <p class="sap-sec-desc sap-reveal" style="color:rgba(255,255,255,.58);max-width:100%;margin-bottom:2rem;">Students are evaluated at the end of each academic term to determine compliance with Satisfactory Academic Progress standards.</p>

                <div class="sap-eval-step">
                    <div class="sap-es-num">01</div>
                    <div class="sap-es-body">
                        <h6>End-of-Term Evaluation</h6>
                        <p>All students are evaluated at the end of each academic term after grades are posted to determine compliance with SAP standards.</p>
                    </div>
                </div>
                <div class="sap-eval-step">
                    <div class="sap-es-num">02</div>
                    <div class="sap-es-body">
                        <h6>Mid-Term Failure → Immediate Probation</h6>
                        <p>If a student fails a course before the term concludes, they are immediately placed on academic probation.</p>
                        <div class="sap-es-warn"><i class="fa-solid fa-triangle-exclamation fa-xs"></i> Effective immediately</div>
                    </div>
                </div>
                <div class="sap-eval-step">
                    <div class="sap-es-num">03</div>
                    <div class="sap-es-body">
                        <h6>Probation Until Course Retaken &amp; Passed</h6>
                        <p>The student remains on academic probation until they retake and pass the failed course when it is next offered.</p>
                    </div>
                </div>
                <div class="sap-eval-step">
                    <div class="sap-es-num">04</div>
                    <div class="sap-es-body">
                        <h6>Second Attempt — Pass or Dismissal</h6>
                        <p>If the student passes on the second attempt, academic probation is removed. If the student fails a second time, they may face <strong style="color:#f59ab0;">academic dismissal</strong> from the university.</p>
                        <div class="sap-es-warn"><i class="fa-solid fa-ban fa-xs"></i> Possible academic dismissal</div>
                    </div>
                </div>
            </div>

            <!-- MTF Table -->
            <div class="col-lg-6 sap-reveal-r" id="sap-mtf">
                <div class="sap-svc-label sap-lbl-dk"><i class="fa-solid fa-hourglass-half fa-xs"></i> Evaluation Timeframe (MTF) Policy</div>
                <h3 style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.35rem;color:#fff;margin-bottom:.75rem;">Maximum Allowable<br><span style="color:var(--sap-gold-l);">Timeframe to Complete</span></h3>
                <p style="font-size:.9rem;color:rgba(255,255,255,.58);line-height:1.8;margin-bottom:1.5rem;">The credit hours attempted cannot exceed <strong style="color:var(--sap-gold-l);">1.5 times</strong> the credit hours required to complete the program. Students exceeding this limit will be withdrawn.</p>

                <div class="sap-mtf-wrap">
                    <table class="sap-mtf-table" id="sap-mtf-tbl">
                        <thead>
                            <tr>
                                <th>Program</th>
                                <th>Normal Duration</th>
                                <th>Max Allowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="sap-mtf-prog">Research Program</span></td>
                                <td><span class="sap-mtf-dur"><i class="fa-solid fa-clock fa-xs"></i> 24 Months</span></td>
                                <td><span class="sap-mtf-max"><i class="fa-solid fa-hourglass-end fa-xs"></i> 54 Months</span></td>
                            </tr>
                            <tr>
                                <td><span class="sap-mtf-prog">Master's Program</span></td>
                                <td><span class="sap-mtf-dur"><i class="fa-solid fa-clock fa-xs"></i> 18 Months</span></td>
                                <td><span class="sap-mtf-max"><i class="fa-solid fa-hourglass-end fa-xs"></i> 27 Months</span></td>
                            </tr>
                            <tr>
                                <td><span class="sap-mtf-prog">Bachelor's Program</span></td>
                                <td><span class="sap-mtf-dur"><i class="fa-solid fa-clock fa-xs"></i> 36 Months</span></td>
                                <td><span class="sap-mtf-max"><i class="fa-solid fa-hourglass-end fa-xs"></i> 72 Months</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="sap-mtf-rule">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    The student will be <strong style="color:var(--sap-gold-l);">withdrawn</strong> once it is determined that they have exceeded the allowable maximum time frame based on the 1.5× credit hour rule.
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== CGPA REQUIREMENTS ======================== -->
<section class="sap-sec sap-cgpa-sec" id="sap-cgpa">
    <div class="container">
        <div class="text-center mb-5 sap-reveal">
            <div class="sap-eyebrow"><i class="fa-solid fa-chart-bar fa-xs"></i> CGPA Requirements</div>
            <h2 class="sap-sec-title">Minimum CGPA to<br><span>Remain Enrolled</span></h2>
            <p class="sap-sec-desc mx-auto">To maintain Satisfactory Academic Progress, students must meet the following minimum CGPA standards reviewed at the end of each academic term after grades are posted.</p>
        </div>

        <div class="row g-4 justify-content-center mb-4">
            <div class="col-md-5 sap-reveal-l">
                <div class="sap-cgpa-card">
                    <div class="sap-cgpa-head">
                        <div class="sap-cgpa-head-icon sap-chi-grad"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div>
                            <h4>Graduate Students</h4>
                            <p>MBA · Master's · DBA</p>
                        </div>
                    </div>
                    <div class="sap-cgpa-body">
                        <div class="sap-cgpa-big sap-cgpa-big-grad">3.0 <span class="sap-cgpa-unit">CGPA</span></div>
                        <div class="sap-cgpa-sub">Minimum maintained throughout enrollment</div>
                        <p class="sap-cgpa-note">CGPA is reviewed at the end of each academic term, after grades have been posted, to ensure compliance. Failure to maintain a 3.0 CGPA may result in academic probation or dismissal.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 sap-reveal-r">
                <div class="sap-cgpa-card">
                    <div class="sap-cgpa-head">
                        <div class="sap-cgpa-head-icon sap-chi-ug"><i class="fa-solid fa-user-graduate"></i></div>
                        <div>
                            <h4>Undergraduate Students</h4>
                            <p>Bachelor's Degree Programs</p>
                        </div>
                    </div>
                    <div class="sap-cgpa-body">
                        <div class="sap-cgpa-big sap-cgpa-big-ug">2.0 <span class="sap-cgpa-unit">CGPA</span></div>
                        <div class="sap-cgpa-sub">Minimum at evaluation and/or end of each term</div>
                        <p class="sap-cgpa-note">Must maintain a minimum CGPA of 2.0 at the time of evaluation and/or at the end of each academic term to remain enrolled as a regular student. Failure may result in probation or dismissal.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="sap-callout sap-call-gold sap-reveal" style="max-width:760px;margin:0 auto;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <p>Failure to meet the minimum CGPA requirements may result in <strong>academic probation or dismissal</strong> in accordance with the university's academic policies. Students are encouraged to seek academic advising early if they anticipate difficulty.</p>
        </div>
    </div>
</section>


<!-- ======================== CHANGE OF GRADE ======================== -->
<section class="sap-sec" style="background:linear-gradient(160deg,#f0f6f9,#e8f2f7);" id="sap-cog">
    <div class="container">
        <div class="text-center mb-5 sap-reveal">
            <div class="sap-eyebrow"><i class="fa-solid fa-file-pen fa-xs"></i> Change of Grade Policy</div>
            <h2 class="sap-sec-title">Grade Appeal &amp;<br><span>Change of Grade Process</span></h2>
            <p class="sap-sec-desc mx-auto">This policy outlines the process to follow when a student disagrees with a grade received at the end of a course and wishes to initiate a formal grade grievance.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 sap-reveal-l">
                <!-- Accordion blocks -->
                <div class="sap-cog-block sap-open" id="sapCog1">
                    <div class="sap-cog-header" onclick="sapToggle('sapCog1')">
                        <div class="sap-cog-header-icon sap-coghi-purpose"><i class="fa-solid fa-bullseye"></i></div>
                        <div class="sap-cog-header-text">
                            <h5>Purpose</h5>
                            <p>Why this policy exists and what it covers</p>
                        </div>
                        <i class="fa-solid fa-chevron-down sap-cog-arrow"></i>
                    </div>
                    <div class="sap-cog-body">
                        <p>This policy is designed to inform the process to follow when a student disagrees with a grade received at the end of a course. It ensures a fair, structured, and transparent mechanism for grade review.</p>
                    </div>
                </div>

                <div class="sap-cog-block" id="sapCog2">
                    <div class="sap-cog-header" onclick="sapToggle('sapCog2')">
                        <div class="sap-cog-header-icon sap-coghi-stmt"><i class="fa-solid fa-scroll"></i></div>
                        <div class="sap-cog-header-text">
                            <h5>Policy Statements</h5>
                            <p>Core rules governing grades and grade authority</p>
                        </div>
                        <i class="fa-solid fa-chevron-down sap-cog-arrow"></i>
                    </div>
                    <div class="sap-cog-body">
                        <p>Grades are the <strong>sole province of the Faculty</strong>. Once the professor reports the grade for a course to the Office of the Registrar, it is not subject to amendment without the written authorization of the faculty member and the Academic Program Director.</p>
                        <p>At the end of each academic session, grades will be made available online to students through the official institutional platform.</p>
                        <p>Students who wish to contest a grade must initiate the grade grievance process within <strong>thirty (30) calendar days</strong> of the date the grade is posted online, with the Vice President of Academic Affairs.</p>
                    </div>
                </div>

                <div class="sap-cog-block" id="sapCog3">
                    <div class="sap-cog-header" onclick="sapToggle('sapCog3')">
                        <div class="sap-cog-header-icon sap-coghi-impl"><i class="fa-solid fa-gears"></i></div>
                        <div class="sap-cog-header-text">
                            <h5>Implementation</h5>
                            <p>How grade changes are processed and approved</p>
                        </div>
                        <i class="fa-solid fa-chevron-down sap-cog-arrow"></i>
                    </div>
                    <div class="sap-cog-body">
                        <p>The Vice President of Academic Affairs, Dean of Students, Academic Directors, and Faculty will be responsible for the implementation of this policy and the supervision of its compliance.</p>
                        <p>A change in grade must be resolved by the <strong>end of the term following the term</strong> in which the grade was originally issued. Grade changes must be submitted from the faculty to the University Registrar on the official <em>"Change of Grade Authorization Form"</em>, with the instructor's signature.</p>
                        <p>All grade changes are subject to administrative approval.</p>
                    </div>
                </div>

                <div class="sap-cog-block" id="sapCog4">
                    <div class="sap-cog-header" onclick="sapToggle('sapCog4')">
                        <div class="sap-cog-header-icon sap-coghi-grieve"><i class="fa-solid fa-scale-balanced"></i></div>
                        <div class="sap-cog-header-text">
                            <h5>Grievance Process</h5>
                            <p>How to appeal a grade beyond the program director</p>
                        </div>
                        <i class="fa-solid fa-chevron-down sap-cog-arrow"></i>
                    </div>
                    <div class="sap-cog-body">
                        <div class="sap-grieve-step">
                            <div class="sap-gs-num">01</div>
                            <div class="sap-gs-body">
                                <h6>Complete the Student Grade Appeal Form</h6>
                                <p>The student must complete the official Student Grade Appeal Form to formally initiate the process.</p>
                            </div>
                        </div>
                        <div class="sap-grieve-step">
                            <div class="sap-gs-num">02</div>
                            <div class="sap-gs-body">
                                <h6>Submit to the Dean's Office</h6>
                                <p>Send the completed form along with any supporting documentation to the Dean's Office.</p>
                            </div>
                        </div>
                        <div class="sap-grieve-step">
                            <div class="sap-gs-num">03</div>
                            <div class="sap-gs-body">
                                <h6>Dean Reviews the Grievance</h6>
                                <p>The Dean will review the grievance and inform the student of the decision in writing.</p>
                            </div>
                        </div>
                        <div class="sap-grieve-step">
                            <div class="sap-gs-num">04</div>
                            <div class="sap-gs-body">
                                <h6>Dean's Decision Is Final</h6>
                                <p>The decision of the Dean on the grade appeal is <strong>final</strong>. No further grievance process is available beyond this point.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sap-cog-block" id="sapCog5">
                    <div class="sap-cog-header" onclick="sapToggle('sapCog5')">
                        <div class="sap-cog-header-icon sap-coghi-comp"><i class="fa-solid fa-calculator"></i></div>
                        <div class="sap-cog-header-text">
                            <h5>Computation of CGPA</h5>
                            <p>How your cumulative grade point average is calculated</p>
                        </div>
                        <i class="fa-solid fa-chevron-down sap-cog-arrow"></i>
                    </div>
                    <div class="sap-cog-body">
                        <p>The cumulative Grade Point Average (CGPA) is computed by assigning every component a percentage based on its portion of the total hours comprising the student's program. Quality points are assigned to each grade given.</p>
                        <p>The CGPA will be calculated by <strong>totalling the assigned quality points</strong> across all coursework, weighted by credit hours. See the Grades &amp; Transcripts page for the full grade scale and quality point table.</p>
                    </div>
                </div>
            </div>

            <!-- Right side: key callouts -->
            <div class="col-lg-4 sap-reveal-r">
                <div style="position:sticky;top:100px;display:flex;flex-direction:column;gap:1rem;">
                    <div style="background:var(--sap-white);border-radius:var(--sap-rad-xl);padding:1.75rem;box-shadow:var(--sap-sh-sm);border:1px solid rgba(0,0,0,.05);">
                        <h5 style="font-family:'Outfit',sans-serif;font-weight:800;font-size:.95rem;color:#1a2d3a;margin:0 0 1rem;display:flex;align-items:center;gap:.6rem;">
                            <i class="fa-solid fa-clock" style="color:var(--sap-gold)"></i> Key Deadlines
                        </h5>
                        <div style="display:flex;flex-direction:column;gap:.65rem;">
                            <div style="background:rgba(212,175,55,.07);border:1px solid rgba(212,175,55,.15);border-radius:10px;padding:.75rem 1rem;">
                                <div style="font-family:'Outfit',sans-serif;font-weight:900;font-size:1.5rem;color:#b8922a;line-height:1;">30 Days</div>
                                <div style="font-size:.75rem;color:var(--sap-muted);margin-top:2px;">Grade appeal window from posting date</div>
                            </div>
                            <div style="background:rgba(39,81,96,.06);border:1px solid rgba(39,81,96,.12);border-radius:10px;padding:.75rem 1rem;">
                                <div style="font-family:'Outfit',sans-serif;font-weight:900;font-size:1.5rem;color:var(--sap-pri);line-height:1;">1 Term</div>
                                <div style="font-size:.75rem;color:var(--sap-muted);margin-top:2px;">Maximum time to resolve grade change</div>
                            </div>
                        </div>
                    </div>
                    <div class="sap-callout sap-call-rose" style="flex-direction:column;">
                        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem;">
                            <i class="fa-solid fa-scale-balanced" style="margin-top:0;"></i>
                            <strong style="font-size:.88rem;color:#445;">Faculty Authority</strong>
                        </div>
                        <p style="font-size:.84rem;">Grades are the sole province of Faculty. No changes can be made without written authorization from the faculty member AND the Academic Program Director.</p>
                    </div>
                    <div class="sap-callout sap-call-teal" style="flex-direction:column;">
                        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem;">
                            <i class="fa-solid fa-user-shield" style="margin-top:0;"></i>
                            <strong style="font-size:.88rem;color:#445;">Responsible Parties</strong>
                        </div>
                        <p style="font-size:.84rem;">VP of Academic Affairs, Dean of Students, Academic Directors, and Faculty all share responsibility for implementing and supervising this policy.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ======================== CTA ======================== -->
<section class="sap-cta-sec">
    <div class="sap-cta-orb sap-cta-o1"></div>
    <div class="sap-cta-orb sap-cta-o2"></div>
    <div class="container">
        <div class="sap-cta-inner">
            <div class="sap-eyebrow" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:var(--sap-gold-l);margin-bottom:1rem;">
                <i class="fa-solid fa-circle-question fa-xs"></i> Need Guidance?
            </div>
            <h2>Questions About Your<br>Academic Standing?</h2>
            <p>Speak with your Academic Advisor or contact the Student Records Office for assistance with SAP, grade appeals, or academic probation guidance.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/contact" class="sap-btn-cta-g"><i class="fa-solid fa-envelope"></i> Contact Advising</a>
                <a href="/existing-student-grades-and-transcript" class="sap-btn-cta-o"><i class="fa-solid fa-table-cells"></i> Grades &amp; Transcripts</a>
            </div>
        </div>
    </div>
</section>


@push("js")
    <script>
        /* ── Scroll Reveal ── */
        const sapObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('sap-vis'); sapObs.unobserve(e.target); }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.sap-reveal, .sap-reveal-l, .sap-reveal-r').forEach(el => sapObs.observe(el));

        /* ── Smooth scroll ── */
        document.querySelectorAll('a[href^="#sap-"]').forEach(a => {
            a.addEventListener('click', e => {
                const t = document.querySelector(a.getAttribute('href'));
                if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
        });

        /* ── Accordion ── */
        function sapToggle(id) {
            const block = document.getElementById(id);
            block.classList.toggle('sap-open');
        }

        /* ── Animated progress bars ── */
        const barObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    document.getElementById('sapBar67').style.width = '67%';
                    document.getElementById('sapBar75').style.width = '75%';
                    barObs.disconnect();
                }
            });
        }, { threshold: 0.3 });
        const barTrigger = document.getElementById('sapBar67');
        if (barTrigger) barObs.observe(barTrigger.closest('.sap-quant-sec') || barTrigger);

        /* ── MTF table row stagger ── */
        document.querySelectorAll('#sap-mtf-tbl tbody tr').forEach((row, i) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-12px)';
            row.style.transition = `opacity .4s ease ${i * 0.1}s, transform .4s ease ${i * 0.1}s`;
        });
        const mtfObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    document.querySelectorAll('#sap-mtf-tbl tbody tr').forEach(r => {
                        r.style.opacity = '1'; r.style.transform = 'translateX(0)';
                    });
                    mtfObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.2 });
        const mtfTable = document.getElementById('sap-mtf-tbl');
        if (mtfTable) mtfObs.observe(mtfTable);
    </script>
@endpush

@endsection