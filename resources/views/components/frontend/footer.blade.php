@props(["officeaddresses"])

<!-- Global Offices Address Section -->
<section class="compact-offices-section">
    <div class="container">
        <!-- Section Header -->
        <div class="compact-offices-header text-center mb-4">
            <h3 class="compact-offices-title">Our Global Offices</h3>
            <p class="compact-offices-subtitle">Connect with us worldwide - Click any office for details</p>
        </div>

        <!-- Offices Grid -->
        <div class="row">
            <!-- UK Headquarters -->
            @foreach ($officeaddresses as $office)                
                <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                    <div class="compact-office-card headquarters-card" data-office="uk" data-bs-toggle="modal"
                        data-bs-target="#officeModal-{{ $office->id }}">
                        <div class="office-card-header">
                            <div class="office-flag-badge">
                                <h5 class="office-country-name mb-0">{{ $office->office_name }}</h5>
                                <img loading="lazy" src="{{ asset('storage/'.$office->image) }}" height="20px" width="30px" alt="UK Flag" class="office-flag-img">
                            </div>

                        </div>
                        <div class="office-card-footer">
                            <span class="click-for-details">Click for details</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
                <x-frontend.footer-country-modal :office="$office" />
            @endforeach
        </div>


    </div>
</section>



<footer>
    <!-- Main Footer Content -->
    <div class="footer-content">
        <div class="container">
            <div class="row">
                <!-- Brand & About -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand">
                        <div class="brand-logo">
                            <div class="logo-symbol">
                                <img loading="lazy" src={{ "/frontend/images/MBA-Final-Logo.png" }} alt="logo">
                            </div>
                            <div class="brand-text">
                                <h4>Master's & M.B.A</h4>

                            </div>
                        </div>
                        <p class="brand-description">
                            Leading provider of Distance Learning MBA, Master's, and Doctorate programmes. We empower Graduates and working professionals with flexible, world-class education that fits their lifestyle.
                        </p>
                        <div class="achievement-stats">
                            <div class="stat-item">
                                <span class="stat-number text-white">10K+</span>
                                <span class="stat-label text-white">Graduates</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number text-white">40+</span>
                                <span class="stat-label text-white">Specializations</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number text-white">17+</span>
                                <span class="stat-label text-white">Years Experience</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Programs -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="section-title">Academic programmes</h5>
                        <ul class="footer-menu">
                            <li><a href="{{ url('/courses?category=MBA') }}">MBA programmes</a></li>
                            <li><a href="{{ url('/courses?category=masters') }}">Master's Degrees</a></li>
                            <li><a href="{{ url('/doctorate') }}">DBA programmes</a></li>
                            <li><a href="{{ url('/doctorate') }}">Practitioners Doctorate</a></li>
                            <li><a href="{{ url('/doctorate') }}">Honorary Doctorate</a></li>
                            <li><a href="#professional-certificate">Professional Certificates</a></li>
                        </ul>
                    </div>
                </div>



                <!-- Contact & Connect -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="section-title">Get In Touch</h5>

                        <!-- Contact Information -->
                        <div class="contact-details">
                            <div class="contact-item text-white">
                                <i class="fas fa-envelope"></i>
                                <div class="contact-info">
                                    <span class="contact-label text-white">Email Us</span>
                                    <a href="mailto:info@higherstudies.uk">info@higherstudies.uk</a>
                                </div>
                            </div>
                            <div class="contact-item text-white">
                                <i class="fas fa-phone"></i>
                                <div class="contact-info">
                                    <span class="contact-label text-white">Call Us</span>
                                    <a href="tel:+447478085900">+44 7478 085900</a>
                                </div>
                            </div>
                            <div class="contact-item text-white">
                                <i class="fas fa-comments"></i>
                                <div class="contact-info">
                                    <span class="contact-label text-white">Live Chat</span>
                                    <span>Available 24/7</span>
                                </div>
                            </div>
                        </div>

                        <!-- Newsletter Signup -->
                        {{-- <div class="newsletter-section">
                            <h6 class="newsletter-title">Stay Updated</h6>
                            <p class="newsletter-desc">Get the latest news about programmes and scholarships</p>
                            <form class="newsletter-form">
                                <div class="input-wrapper">
                                    <input type="email" class="newsletter-input" placeholder="Your email address"
                                        required>
                                    <button type="submit" class="newsletter-submit">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Footer Content -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="bottom-content">
                <div class="social-media">
                    <span class="social-label">Follow Us:</span>
                    <div class="social-links">
                        <a href="https://www.facebook.com/mba.uk.usa" class="social-link facebook" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.linkedin.com/school/world-academy-for-research-and-development/posts/?feedView=all" class="social-link linkedin" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.instagram.com/worldacademy.uk/" class="social-link instagram" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/@worldacademy-uk" class="social-link youtube" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://wa.me/message/E6TQQNCIJ3N7J1" class="social-link facebook" aria-label="YouTube">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-legal">
                    <div class="legal-links">
                        <a href="/privacy-policy">Privacy Policy</a>
                        <a href="/terms-condition">Terms & Conditions</a>
                        <a href="/refund-policy">Refund Policy</a>
                        <a href="/courses">Courses</a>
                    </div>
                    <div class="copyright">
                        <p>&copy; {{ now()->year }} MBA-EDU. All Rights Reserved. | Empowering Education Worldwide</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Bottom -->
</footer>
