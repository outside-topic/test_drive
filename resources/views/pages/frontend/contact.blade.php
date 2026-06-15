@extends('components.layouts.home-layout')

@section('content')

        <!-- Contact Hero Section -->
        <section class="contact-hero py-5 bg-navy text-white position-relative overflow-hidden">
            <div class="container py-lg-5 position-relative z-1 text-center">
                <div class="badge-premium-modern mb-4 d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 border-white border-opacity-20 text-white">
                    <span class="pulse-dot"></span>
                    <span class="fw-semibold text-uppercase tracking-wider">Contact Us</span>
                </div>
                <h1 class="display-4 fw-bold mb-3 font-heading">Get in Touch With Us!</h1>
                <p class="lead opacity-75 mx-auto" style="max-width: 600px;">
                    Feel Free to contact us any time. We will get back to you as soon as we can!
                </p>
            </div>
            <div class="hero-shape-1 position-absolute opacity-10"></div>
            <div class="hero-shape-2 position-absolute opacity-10"></div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section py-5 bg-light">
            <div class="container py-lg-4">
                <div class="row g-5">
                    <!-- Contact Form -->
                    <div class="col-lg-7">
                        <div class="contact-form-card bg-white p-4 p-lg-5 rounded-4 shadow-sm border h-100">
                            <h3 class="fw-bold text-navy mb-4 font-heading">Send Us a Message</h3>
                            <x-forms.form method="POST" action="/contact" class="row g-4">

                                <input name="user_time" hidden>
                                <input name="user_timezone" hidden>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy">Name</label>
                                    <input type="text" name="name" class="form-control unique-form-input" placeholder="Your Full Name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-navy">Email</label>
                                    <input type="email" name="email" class="form-control unique-form-input" placeholder="Your Email Address" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold text-navy">Message</label>
                                    <textarea name="message" class="form-control unique-form-input" rows="5" placeholder="How can we help you?" required></textarea>
                                </div>
                                <div class="col-12 text-end mt-4">
                                    <button type="submit" class="btn btn-primary-modern px-5 py-3 shadow-sm hover-lift"> Send Message <i class="fa-solid fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </x-forms.form>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-5">
                        <div class="contact-info-card bg-white p-4 p-lg-5 rounded-4 shadow-sm border h-100">
                            <h3 class="fw-bold text-navy mb-4 font-heading">Contact Information</h3>
                            
                            <div class="contact-info-list d-flex flex-column gap-4">
                                <!-- Phone -->
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle-lg bg-primary-light text-navy rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                                        <i class="fa-solid fa-phone fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-navy mb-1">Phone</h5>
                                        <a href="tel:+447478085900" class="text-decoration-none text-muted hover-text-navy transition-all">+44 7478085900</a>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle-lg bg-gold-light text-gold rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                                        <i class="fa-solid fa-envelope fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-navy mb-1">Email</h5>
                                        <a href="mailto:info@higherstudies.uk" class="text-decoration-none text-muted hover-text-navy transition-all">info@higherstudies.uk</a>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle-lg bg-secondary-light text-secondary-custom rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm">
                                        <i class="fa-solid fa-location-dot fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-navy mb-1">Operational Office</h5>
                                        <p class="text-muted mb-0 lh-base">
                                            Unit# 13, 1st Floor, Heron House, 2 Heigham Road, London, E6 2JG, UK
                                        </p>
                                    </div>
                                </div>

                                <!-- Social Links -->
                                <div class="pt-4 border-top mt-2">
                                    <h5 class="fw-bold text-navy mb-3">Follow Us</h5>
                                    <div class="d-flex gap-3">
                                        <a href="#" class="social-btn facebook bg-primary-light text-navy rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm transition-all hover-lift" style="width: 45px; height: 45px;">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-btn instagram bg-secondary-light text-secondary-custom rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm transition-all hover-lift" style="width: 45px; height: 45px;">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        <a href="#" class="social-btn twitter bg-light text-navy rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm transition-all hover-lift" style="width: 45px; height: 45px;">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section (Optional but good for premium feel) -->
        <section class="map-section">
            <div class="w-100" style="height: 400px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2483.5413337637845!2d0.03816507646549927!3d51.521639971816!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47d8a6498a964e77%3A0xc3485006b51c8a1e!2s2%20Heigham%20Rd%2C%20London%20E6%202JG%2C%20UK!5e0!3m2!1sen!2sbd!4v1752047495002!5m2!1sen!2sbd" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>


@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const now = new Date();
            const time = now.toISOString();
            const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

            // set for ALL user_time inputs
            document.querySelectorAll('[name="user_time"]').forEach(input => {
                input.value = time;
            });

            // set for ALL user_timezone inputs
            document.querySelectorAll('[name="user_timezone"]').forEach(input => {
                input.value = timezone;
            });
        });
    </script>
@endpush

@endsection