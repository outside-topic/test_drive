@extends('components.layouts.home-layout')

@section('content')

<!-- Hero -->
<section class="terms-hero">
    <h1>Terms & Conditions</h1>
    <p>World Academy Programme Terms</p>
</section>

<!-- Content -->
<div class="terms-container">

    <!-- Intro -->
    <div class="terms-card terms-highlight">
        <p>
            By enrolling in any World Academy education program, you agree to strictly follow 
            all terms and conditions. These rules ensure the integrity, quality, and compliance 
            of our academic programs.
        </p>
    </div>

    <!-- Rules -->
    <div class="terms-card">
        <h4>Programme Rules & Compliance</h4>
        <ul class="terms-list">

            <li>All participants must comply with all rules and regulations at all times.</li>

            <li>World Academy may update or amend rules as required by the Qualification Body.</li>

            <li>Compliance with accreditation standards is mandatory for all candidates.</li>

            <li>Candidates should collect printed certificates within one year of result publication.</li>

            <li>Unauthorized sharing, reproduction, or modification of any materials is strictly prohibited.</li>

            <li>All learning materials remain the exclusive property of World Academy.</li>

            <li>Sharing user IDs or passwords is strictly forbidden.</li>

            <li>Violation of any rules may result in enrolment cancellation without refund.</li>

            <li>World Academy reserves the right to cancel enrolment at its discretion.</li>

            <li>Time extension requests must be formally submitted and approved.</li>

            <li>Modules, schedules, and materials may be updated when necessary.</li>

        </ul>
    </div>

    <!-- Warning -->
    <div class="terms-card terms-warning">
        <h5 style="color: var(--secondary-color); font-family: var(--font-heading);">
            ⚠️ Disciplinary Action
        </h5>
        <p class="mb-0">
            Noncompliance with these terms will result in immediate disciplinary action, 
            including possible expulsion. All decisions made by World Academy are final and binding.
        </p>
    </div>

    <!-- Contact -->
    <div class="terms-card text-center">
        <h5 style="color: var(--primary-color); font-family: var(--font-heading);">
            📩 Contact for Complaints
        </h5>
        <p class="mb-1">For any concerns, reach out to:</p>
        <strong>info@higherstudies.uk</strong>
    </div>


</div>

@endsection