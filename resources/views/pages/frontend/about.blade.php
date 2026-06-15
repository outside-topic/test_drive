@extends('components.layouts.home-layout')

@section('content')


<!-- About Page Hero - v3 Premium: Immersive Experience -->
<section class="about-hero-v3">
    <div class="mesh-bg"></div>

    <div class="container hero-inner">
        <!-- Part 1: Welcome Header -->
        <div class="hero-header-v3">
            <h1>Excellence in Professionalism</h1>
            <p class="sub-welcome">
                Welcome to World Academy for Research and Development. We bridge the gap between ambition and success
                through globally recognized Higher Education and Professional Certifications.
            </p>
        </div>

        <!-- Part 2: Program Pillars -->
        <div class="program-blocks-v3">
            <!-- Higher Education -->
            <div class="p-block-v3">
                <h3>Higher Education programs</h3>
                <p>
                    Globally recognized programs like Master's, MBA, and Doctorate degrees. Awarded from renowned
                    universities in France, USA, and Switzerland, ensuring prestige and global mobility.
                </p>
            </div>
            <!-- Certifications -->
            <div class="p-block-v3">
                <h3>Professional Certifications</h3>
                <p>
                    Certified Professional Credential, Post Graduate Diplomas and Professional Diplomas across various
                    disciplines. Meticulously crafted to be application-focused and job-oriented, ensuring practical
                    knowledge applicable to your career.
                </p>
            </div>
            <!-- Flexible Learning -->
            <div class="p-block-v3">
                <h3>Flexible Learning Options</h3>
                <p>
                    With flexible learning options, we cater to the diverse needs of our global clientele, ensuring that
                    education fits into your professional life seamlessly.
                </p>
            </div>
        </div>

        <!-- Part 3: Affiliations Ribbon -->
        <div class="affiliations-v3">
            <h4 class="aff-title">Our commitment to excellence is reflected in our affiliations</h4>
            <div class="aff-logos-v3">
                <span class="aff-text-logo">SHRM</span>
                <span class="aff-text-logo">HRCI</span>
                <span class="aff-text-logo">ATD</span>
                <span class="aff-text-logo">Cambridge Academy</span>
                <span class="aff-text-logo">CPD Group UK</span>
                <span class="aff-text-logo">NHRCA - UK</span>
            </div>
        </div>


        <!-- Part 4: Global Presence & Mission -->
        <div class="mission-global-v3">
            <div class="global-stat-card-v3">
                <img src="{{ asset('frontend/images/comm.jpg') }}" alt="Global Network">
                <div class="stats-overlay-v3">
                    <div class="stat-v3-item">
                        <b>60+</b>
                        <span>Countries</span>
                    </div>
                    <div class="stat-v3-item">
                        <b>80,000+</b>
                        <span>Professionals</span>
                    </div>
                </div>
            </div>
            <div class="mission-text-v3">
                <h2>Our Commitment to Quality</h2>
                <p>
                    World Academy serves as a global partner of esteemed Universities celebrated worldwide for their
                    academic success and innovative pedagogy. We are committed to delivering quality education that
                    fosters professional growth and organizational success.
                </p>
                <p>
                    Join us to advance your career and contribute to a sustainable, competitive business world.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Corporate Brochure Section - v3 -->
@if($commonBrochure)
    <section class="brochure-cta-section" data-aos="fade-up">
        <div class="container">
            <div class="brochure-glass-card">
                <div class="brochure-info">
                    <h2>World Academy for Research and Development</h2>
                    <p>To get our Corporate Brochure, click on download button and register</p>
                </div>
                <div class="brochure-action">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#waApplyModal" class="btn btn-brochure-download"> Click Here to Download <i class="fa-solid fa-download"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif

<!-- Modal -->
<div class="modal fade" id="waApplyModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content wa_modal_content">

            <!-- Header -->
            <div class="modal-header wa_modal_header">
                <h5 class="modal-title">Brochure Download Form</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4">

                <x-forms.form action="/request-common-brochure" method="POST">
                    <!-- Name -->
                    <div class="mb-3">
                        <label class="wa_label">Full Name</label>
                        <input type="text" class="form-control wa_input" name="name" placeholder="Enter your name">
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="wa_label">Email Address</label>
                        <input type="email" class="form-control wa_input" name="email" placeholder="Enter your email" required>
                    </div>

                    <!-- Contact -->
                    <div class="mb-3">
                        <label class="wa_label">Contact Number</label>
                        <input type="text" class="form-control wa_input" name="contact">
                    </div>

                    <!-- Country -->
                    <div class="mb-3">
                        <label class="wa_label">Country</label>
                        <input type="text" class="form-control wa_input" name="country">
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn wa_btn_submit w-100 mt-2">
                        Submit Application
                    </button>

                </x-forms.form>

            </div>

        </div>
    </div>
</div>

<!-- Success Story Section - v3 -->
<section class="success-story-v3">
    <div class="container">
        <div class="ss-header-v3">
            <h2 data-aos="fade-up">Success Story during the last decade</h2>
            <div class="underline" data-aos="zoom-in"></div>
        </div>
        <div class="ss-grid-v3">
            <!-- Global Presence -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="100">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-earth-americas"></i>
                </div>
                <b>60+</b>
                <span>Global Presence (Countries)</span>
            </div>
            <!-- MBA-MASTER'S -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="200">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <b>40+</b>
                <span>MBA-MASTER'S Courses</span>
            </div>
            <!-- Professional Credentials -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="300">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <b>70+</b>
                <span>Credentials Developed</span>
            </div>
            <!-- Certificate Programs -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="400">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-award"></i>
                </div>
                <b>100+</b>
                <span>Certificate Programs</span>
            </div>
            <!-- Corporates Served -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="500">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-building"></i>
                </div>
                <b>100+</b>
                <span>Corporates Served</span>
            </div>
            <!-- Professionals Connected -->
            <div class="ss-card-v3" data-aos="fade-up" data-aos-delay="600">
                <div class="ss-icon-v3">
                    <i class="fa-solid fa-users"></i>
                </div>
                <b>80,000+</b>
                <span>Professionals Connected</span>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section - v3 -->
<section class="mission-vision-v3">
    <div class="container">
        <div class="mv-grid-v3">
            <!-- Our Mission -->
            <div class="mv-card-v3 text-center" data-aos="fade-right">
                <div class="mv-icon-v3 mx-auto">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <h2>Our Mission</h2>
                <p>
                    Become the number one choice for Professionals & Corporates in the domain of Executive Education,
                    Professional Credentials, Accreditation Support & Professional Certifications focusing on Quality,
                    Affordability, Visibility, Diversity & Acceptability.
                </p>
            </div>
            <!-- Our Vision -->
            <div class="mv-card-v3 text-center" data-aos="fade-left">
                <div class="mv-icon-v3 mx-auto">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <h2>Our Vision</h2>
                <p>
                    Become the number one choice for Professionals & Corporates in the domain of Executive Education,
                    Professional Credentials, Accreditation Support & Professional Certifications focusing on Quality,
                    Affordability, Visibility, Diversity & Acceptability.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Registration & Accreditation Section - v3 -->
<section class="registration-section-v3">
    <div class="container">
        <div class="reg-container-v3">
            <div class="reg-card-v3" data-aos="fade-up">
                <div class="reg-badge-v3">Official Registration</div>
                <h2 class="reg-uk-title">UK Register of Learning Provider</h2>

                <div class="reg-content-v3">
                    <div class="reg-logo-box-v3">
                        <img src="{{ asset('frontend/images/ward-main-logo.webp') }}">
                    </div>

                    <div class="reg-info-v3">
                        <p>Institute Name: <b>World Academy for Research and Development LTD</b></p>
                        <p>Registration Status: <b>UKRLP Registered</b></p>
                        <div class="ukprn-tag">UKPRN: 10091773</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accreditation and Recognition Subsection -->
        <div class="acc-subsection-v3">
            <h2 class="acc-title-v3" data-aos="fade-up">Accreditation and Recognition</h2>
            <div class="acc-grid-v3">
                <!-- NQual Accreditation -->
                <div class="acc-card-v3 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="acc-logo-box-v3 mx-auto">
                        <img src="{{ asset('frontend/images/nqual.webp') }}" alt="NQual Accreditation Logo">
                    </div>
                    <h3>Nqual accreditation-UK (an Ofqual regulated accreditation body)</h3>
                    <p>
                        World Academy for Research and Development is an approved center by NQual, a UK-based awarding
                        organization regulated by Ofqual, the Office of Qualifications and Examinations Regulation in
                        the UK. This accreditation ensures that the qualifications and training programs offered by
                        World Academy meet rigorous UK standards for education and professional development.
                    </p>
                </div>

                <!-- AAA Accreditation -->
                <div class="acc-card-v3 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="acc-logo-box-v3 mx-auto">
                        <img src="{{ asset('frontend/images/AAA.png') }}" class="iso-img">
                    </div>
                    <h3>American Accreditation Association (AAA-USA)</h3>
                    <p>
                        AAA is the American Accreditation Association, recognized by the US government- state
                        corporation commission of the commonwealth of Virginia State, and authorized to transact its
                        accreditation services by the articles of corporation under Title 13.1 of the Code of Virginia
                        World Academy has achieved this prestigious accreditation due to technical competencies for
                        certification services.
                    </p>
                </div>
            </div>
        </div>

        <!-- ISO Certifications Subsection -->
        <div class="iso-subsection-v3">
            <h2 class="acc-title-v3" data-aos="fade-up">
                <img src="{{ asset('frontend/images/iso.webp') }}" class="iso-img">
            </h2>
            <div class="iso-grid-v3 text-center">
                <!-- ISO 17024 -->
                <div class="iso-card-v3" data-aos="fade-up">

                    <div class="iso-details-v3">
                        <h3>ISO/IEC 17024:2012</h3>
                        <p>Conformity assessment — General requirements for bodies operating certification of persons
                        </p>
                        <div class="iso-scope-box">
                            <h4>Scope</h4>
                            <p>Professional Qualification, Professional Certification, Certified Professional
                                Credential, Higher Education, Diploma, Higher National Diploma, Post Graduate Diploma,
                                Online Education, Technical & Vocational Certification, Technical & Vocational
                                Education, Professional Education, Professional Membership, Professional Standard
                                Evaluation, Individuals Auditor Licensing, Professional Licensing, Organizational
                                Standard Evaluation, Certified Professional Accountant, Certified Financial Analyst,
                                Certified HR Auditor, Certified Public Accountant</p>
                        </div>
                        <div class="iso-meta-v3 justify-content-center">
                            <div class="iso-meta-item">Certificate No: <b>0909043</b></div>
                            <div class="iso-meta-item">Verification: <a href="http://www.aqscertifications.com" target="_blank" class="iso-verify-link">www.aqscertifications.com</a></div>
                        </div>
                    </div>
                </div>

                <!-- ISO 30414 -->
                <div class="iso-card-v3" data-aos="fade-up">

                    <div class="iso-details-v3">
                        <h3>ISO 30414:2018</h3>
                        <p>Human resource management — Guidelines for internal and external human capital reporting</p>
                        <div class="iso-scope-box">
                            <h4>Scope</h4>
                            <p>Audit of HR Practices for Companies, Issuance of Auditor License for Human Resources
                                areas and Accredit Organizations related to Education, Training and HR Services (Audit
                                of Human Resource Practice of the Organization, Issuance of Lead Auditor Training for
                                Human Resource areas, Conduct Lead Auditor Training for Human Resource areas, Accredit
                                other organizations services related with Human Resource areas, Accredit Assessment
                                Center, Accredit Outsourcing Firm, Accredit Training Institute, Accredit Trainer,
                                Accredit Job Placement Organization, Accredit Education Institute)</p>
                        </div>
                        <div class="iso-meta-v3 justify-content-center">
                            <div class="iso-meta-item">Certificate No: <b>0909044</b></div>
                            <div class="iso-meta-item">Verification: <a href="http://www.aqscertifications.com"
                                    target="_blank" class="iso-verify-link">www.aqscertifications.com</a></div>
                        </div>
                    </div>
                </div>

                <!-- ISO 40180 -->
                <div class="iso-card-v3" data-aos="fade-up">

                    <div class="iso-details-v3">
                        <h3>ISO/IEC 40180:2017</h3>
                        <p>Information Technology-Quality for learning, education and training</p>
                        <div class="iso-scope-box">
                            <h4>Scope</h4>
                            <p>This document provides the fundamentals and the reference framework for quality
                                assurance, quality management and quality improvement in IT-enhanced learning, education
                                and training (called E-Learning). E-learning Management System, Online Diploma & Post
                                Graduate Diploma, Online Certification course, Online MBA/ Masters Programs, Online
                                Training.</p>
                        </div>
                        <div class="iso-meta-v3 justify-content-center">
                            <div class="iso-meta-item">Certificate No: <b>0909081</b></div>
                            <div class="iso-meta-item">Verification: <a href="http://www.aqscertifications.com"
                                    target="_blank" class="iso-verify-link">www.aqscertifications.com</a></div>
                        </div>
                    </div>
                </div>

                <!-- ISO 29993 -->
                <div class="iso-card-v3" data-aos="fade-up">

                    <div class="iso-details-v3">
                        <h3>ISO 29993:2017</h3>
                        <p>Learning Services Outside Formal Education</p>
                        <div class="iso-scope-box">
                            <h4>Scope</h4>
                            <p>Online Diploma & Post Graduate Diploma, Online Certification course, Online MBA/ Masters
                                Programs, Online Training Programs, Online Professional Education, Instructor-lead
                                virtual class based certification.</p>
                        </div>
                        <div class="iso-meta-v3 justify-content-center">
                            <div class="iso-meta-item">Certificate No: <b>0909082</b></div>
                            <div class="iso-meta-item">Verification: <a href="http://www.aqscertifications.com"
                                    target="_blank" class="iso-verify-link">www.aqscertifications.com</a></div>
                        </div>
                    </div>
                </div>

                <!-- ISO 21001 -->
                <div class="iso-card-v3" data-aos="fade-up">

                    <div class="iso-details-v3">
                        <h3>ISO 21001:2018</h3>
                        <p>Educational organizations — Management systems for educational organizations</p>
                        <div class="iso-scope-box">
                            <h4>Scope</h4>
                            <p>Professional Education, Professional Certification, Certified Professional Credential,
                                Higher Education, Diploma, Higher National Diploma, Post Graduate Diploma, Online
                                Education, Technical & Vocational Education, Accreditation and Global Placement</p>
                        </div>
                        <div class="iso-meta-v3 justify-content-center">
                            <div class="iso-meta-item">Certificate No: <b>SCK/17/WAR/22/44/3113</b></div>
                            <div class="iso-meta-item">
                                Verification:
                                <a href="http://www.sckcerts.com" target="_blank"
                                    class="iso-verify-link">www.sckcerts.com</a> |
                                <a href="https://www.iafcertsearch.org" target="_blank" class="iso-verify-link">IAF
                                    Search</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SHRM Aligned Section -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/Shrm-Academically-Aligned.webp') }}" class="mx-auto d-block"
                style="max-width: 200px; height: auto;">
            <h2 class="acc-title-v3" data-aos="fade-up">SHRM Academically Aligned</h2>

            <!-- Intro Card -->
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-icon-box-v3">
                    <i class="fa-solid fa-circle-question"></i>
                </div>
                <div class="shrm-info-v3">
                    <h3>DO YOU KNOW IF YOUR HR IS FOLLOWING THE RIGHT PRACTICE?</h3>
                    <p>
                        For many years HR has evolved due to various factors and one of the recent events was the
                        pandemic in 2019. Many companies have adapted this reality and moved forward for more efficient
                        HR practices. World Academy is a proud provider of SHRM aligned Post Graduate Diploma in HUMAN
                        RESOURCE MANAGEMENT that offers curriculum that is ethical, legal, culturally accepted globally.
                    </p>
                </div>
            </div>

            <!-- Grid for SHRM Details -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="shrm-card-v3 h-100" data-aos="fade-up">
                        <div class="shrm-info-v3">
                            <h3>SOCIETY FOR HUMAN RESOURCE MANAGEMENT (SHRM)</h3>
                            <p>
                                The Society for Human Resource Management (SHRM) is a professional organization
                                dedicated to advancing the HR profession and its members through education, research,
                                advocacy, and networking opportunities. With over 300,000 members in 165 countries, SHRM
                                provides resources and tools that help HR professionals stay updated on industry news,
                                trends, and best practices. The organization offers certification programs, access to HR
                                conferences and events, and publishes instructional materials to help members develop
                                their skills and knowledge. SHRM also advocates for HR policies and legislation that
                                promote workplace fairness and diversity.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="shrm-card-v3 h-100" data-aos="fade-up">
                        <div class="shrm-info-v3">
                            <h3>SHRM ALIGNED PROGRAM</h3>
                            <p>
                                A SHRM aligned program is an educational course designed by subject matter experts to
                                meet the standards set forth by the Society for Human Resource Management (SHRM), the
                                premier organization for HR professionals. These programs are designed to support HR
                                professionals in their professional development and to ensure that attendees are
                                equipped with up-to-date knowledge and skills required for their respective roles in HR.
                                A SHRM aligned program is designed to provide learners with a comprehensive and relevant
                                curriculum, which is aligned with the current trends and best practices in HR
                                management.
                            </p>
                        </div>
                    </div>
                </div>
            </div>


            <p class="shrm-ref-text-v3">Reference: SHRM - The Voice of All Things Work. (2023, June 21). <b>SHRM</b></p>
        </div>

        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/shrm-01.webp') }}" class="mx-auto d-block" style="height: auto; max-width: 200px;">
            <h2 class="acc-title-v3" data-aos="fade-up">SHRM Recognition</h2>

            <!-- Intro Card -->
            <div class="shrm-card-v3" data-aos="fade-up">

                <div class="shrm-info-v3">
                    <h3>Have you completed CP/ SCP from SHRM?</h3>
                    <p>
                        Are you looking for Recertification Credit Points [PDC] for your SHRM Certification Program?
                        Great Opportunity indeed! World Academy is an Approved Recertification Provider of Society for
                        Human Resource Management - USA.
                    </p>
                    <br>
                    <p>There are mor than 50 HR related courses which are SHRM approved for their recertification credit
                        points. Join World Academy’s exclusive Certification Programs and get your SHRM Recertification
                        Credit Point FREE Our HR related Workshops, Certification, Training, Online Training are
                        recognized by Society for Human Resource Management - USA. for recertification credit point
                        [PDCs] of their certification program. This indicates that the curriculum, material, tools which
                        we usually use in our programs are recognized by Globally Accepted Certification Providers</p>
                </div>
            </div>
        </div>

        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/cpd-logo.jpg') }}" class="mx-auto d-block" style="height: auto; max-width: 200px;">
            <h2 class="acc-title-v3" data-aos="fade-up">National CPD Certification UK</h2>

            <!-- Intro Card -->
            <div class="shrm-card-v3" data-aos="fade-up">

                <div class="shrm-info-v3">
                    <p>We are proud to be officially accredited by The National CPD Certification UK, the world’s leading independent CPD body.

                    This accreditation confirms our commitment to high-quality professional training and ensures that our courses meet rigorous international standards. For our learners and partners, it means:

                    Quality Assured: Our training materials are independently evaluated.
                    Professional Value: Programs are designed to advance skills and careers.
                    Global Acceptance: CPD credits earned are recognized by employers and institutions worldwide.
                    
                    <span> <i>Website:</i> https://cpd-certification.uk</span>
                </p>
                </div>
            </div>
        </div>

        <!-- HRCI Approved Provider -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/HRCI Certificate provider.jpeg') }}" class="mx-auto d-block" style="height: auto; max-width: 200px;" alt="HRCI Logo">
            <h2 class="acc-title-v3" data-aos="fade-up">HRCI Approved Academic Provider - USA</h2>
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-info-v3">
                    <p>World Academy for Research & development is an Approved Provider of HRCI- USA</p>
                </div>
            </div>
        </div>

        <!-- Cambridge Academy of Professionals -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/cambridge-academy.webp') }}" class="mx-auto d-block" style="height: auto; max-width: 200px;" alt="CAP Logo">
            <h2 class="acc-title-v3" data-aos="fade-up">Cambridge Academy of Professionals (CAP) - UK</h2>
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-info-v3">
                    <p>Cambridge Academy of Professionals, London, UK is one of the largest Professional Community.
                        World Academy for Research & development is an accredited institutes of Cambridge Academy of
                        Professionals – UK.</p>
                    <br>
                    <p>WARD offers number of Professional Certification Programs with the accreditation from Cambridge
                        Academy of Professionals. <b>Approved Center No: 124791</b></p>
                </div>
            </div>
        </div>

        

        <!-- ATD - USA -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/APTD & CPTD 2026.jpeg') }}" loading="lazy" class="mx-auto d-block" style="height: auto; max-width: 200px;" alt="ATD Logo">
            <h2 class="acc-title-v3" data-aos="fade-up">ATD</h2>
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-info-v3">
                    <p>World Academy for Research & Development has been pre-approved by the ATD Certification Institute to offer programs that can be used towards initial eligibility and recertification of the Certified Professional in Talent Development (CPTD) and Associate Professional in Talent Development (APTD) credentials.</p>
                </div>
            </div>
        </div>

        <!-- PROFQUAL - UK -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/profqual.webp') }}" class="mx-auto d-block" loading="lazy" style="height: auto; max-width: 200px;" alt="PROFQUAL Logo">
            <h2 class="acc-title-v3" data-aos="fade-up">PROFQUAL – UK</h2>
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-info-v3">
                    <p>World Academy for Research & Development is an approved center of ProfQual to provide Programs
                        with accreditation support from ProfQual.</p>
                </div>
            </div>
        </div>

        <!-- Board of HR Certification - UK -->
        <div class="shrm-subsection-v3 text-center">
            <img src="{{ asset('frontend/images/NHRCA-UK-logo.png') }}" loading="lazy" class="mx-auto d-block" style="height: auto; max-width: 200px;" alt="BHRC Logo">
            <h2 class="acc-title-v3" data-aos="fade-up">NHRCA - UK</h2>
            <div class="shrm-card-v3" data-aos="fade-up">
                <div class="shrm-info-v3">
                    <p>The National Human Resource Certification Academy (NHRCA) is a professional certification Institute registered in the United Kingdom, dedicated to advancing professional excellence in Human Resource Management.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
