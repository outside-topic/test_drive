@extends('components.layouts.home-layout')

@section('content')

<!-- Hero Section -->
<section class="privacy-hero">
    <h1>Privacy Policy</h1>
    <p>Your Privacy & Security at WARD</p>
</section>

<!-- Content -->
<div class="privacy-container">

    <!-- Intro -->
    <div class="privacy-card privacy-highlight">
        <p>
            We are committed to protecting your personal and financial information with the highest standards 
            of confidentiality and security.
        </p>
    </div>

    <!-- Section 1 -->
    <div class="privacy-card">
        <h4>1. Information We Collect</h4>
        <ul>
            <li>Directly from you when filling forms or registering.</li>
            <li>Automatically through cookies and tracking technologies.</li>
            <li>From third-party sources when applicable.</li>
        </ul>
        <p>
            Data may include name, email, contact details, academic info, IP address, and browser type.
        </p>
    </div>

    <!-- Section 2 -->
    <div class="privacy-card">
        <h4>2. Use of Personal Information</h4>
        <ul>
            <li>Provide and improve educational services</li>
            <li>Communicate updates and respond to inquiries</li>
            <li>Personalize website experience</li>
            <li>Ensure legal compliance and prevent misuse</li>
        </ul>
    </div>

    <!-- Section 3 -->
    <div class="privacy-card">
        <h4>3. Cookies & Tracking</h4>
        <p>
            We use cookies to improve your experience, analyze traffic, and remember preferences. 
            You can manage cookies anytime from your browser settings.
        </p>
    </div>

    <!-- Section 4 -->
    <div class="privacy-card">
        <h4>4. Data Sharing & Disclosure</h4>
        <p>
            We do not sell your personal data. Information is shared only when necessary to provide services, 
            comply with laws, or protect our rights. Third-party providers must follow strict privacy standards.
        </p>
    </div>

    <!-- Section 5 -->
    <div class="privacy-card">
        <h4>5. Data Security & Retention</h4>
        <p>
            We implement strong security measures to protect your data. Information is stored only as long 
            as needed or required by law.
        </p>
    </div>

    <!-- Section 6 -->
    <div class="privacy-card">
        <h4>6. Your Rights</h4>
        <p>
            You may have rights to access, correct, delete your data, restrict processing, or file complaints 
            depending on your location.
        </p>
    </div>

    <!-- Section 7 -->
    <div class="privacy-card">
        <h4>7. Children’s Privacy</h4>
        <p>
            We do not knowingly collect data from children under 16 without parental consent. 
            Contact us if such data has been submitted.
        </p>
    </div>

    <!-- Section 8 -->
    <div class="privacy-card">
        <h4>8. Changes to This Policy</h4>
        <p>
            This policy may be updated occasionally. Changes will be posted here with an updated effective date.
        </p>
    </div>

    <!-- Contact -->
    <div class="privacy-card privacy-highlight text-center">
        <h5 style="color: var(--primary-color);">📩 Contact Us</h5>
        <p class="mb-0">
            If you have any questions, contact us at:
        </p>
        <strong>info@higherstudies.uk</strong>
    </div>


</div>

@endsection