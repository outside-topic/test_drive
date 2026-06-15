@extends('components.layouts.home-layout')

@section('content')

<!-- Hero -->
<section class="refund-hero">
    <h1>Refund & Fee Adjustment Policy</h1>
    <p>World Academy Refund Policy</p>
    <div class="refund-meta">Effective Date: April 19, 2025</div>
</section>

<!-- Content -->
<div class="refund-container">

    <!-- Intro -->
    <div class="refund-card refund-highlight">
        <p>
            World Academy maintains a strict and transparent refund policy to ensure fairness. 
            By enrolling, you agree to the following terms and conditions.
        </p>
    </div>

    <!-- Non Refundable -->
    <div class="refund-card">
        <h4>Non-Refundable Fees</h4>
        <p>
            All deposited fees are generally non-refundable. However, if you notify us within 
            seven (7) days of enrollment, you may request to transfer your fees to another program. 
            Full withdrawal requests are subject to approval at our discretion.
        </p>
    </div>

    <!-- Refund Requests -->
    <div class="refund-card">
        <h4>Refund Requests</h4>
        <p>
            Refund requests must be submitted in writing within seven (7) days of the program start date, 
            clearly stating the reason. A processing fee will be deducted from approved refunds.
        </p>
    </div>

    <!-- Course Cancellation -->
    <div class="refund-card">
        <h4>Course Cancellation</h4>
        <p>
            If a course is cancelled by World Academy, participants will receive a full refund 
            within thirty (30) days.
        </p>
    </div>

    <!-- Partial Refund -->
    <div class="refund-card">
        <h4>Partial Refunds</h4>
        <p>
            If up to 10% of the course is completed, a partial refund may be issued. 
            After exceeding 10% or receiving a passing grade, refunds are no longer eligible.
        </p>
    </div>

    <!-- Digital -->
    <div class="refund-card">
        <h4>Digital Materials</h4>
        <p>
            All digital content is non-returnable and non-refundable once accessed or downloaded.
        </p>
    </div>

    <!-- Processing -->
    <div class="refund-card">
        <h4>Processing Timeline</h4>
        <p>
            Approved refunds are processed within thirty (30) days. Credit card payments will be refunded 
            to the original card within this timeframe.
        </p>
    </div>

    <!-- Warning -->
    <div class="refund-card refund-warning">
        <h5 style="color: var(--secondary-color); font-family: var(--font-heading);">
            ⚠️ Important Notice
        </h5>
        <p>
            Refund approval is subject to review. World Academy reserves full authority 
            over final decisions regarding refunds and adjustments.
        </p>
    </div>

    <!-- Contact -->
    <div class="refund-card refund-contact">
        <h5 style="font-family: var(--font-heading); color: var(--primary-color);">
            📩 Contact for Refund Requests
        </h5>
        <p class="mb-1">Phone: +8801718-995505</p>
        <p class="mb-0"><strong>Email: info@higherstudies.uk</strong></p>
    </div>


</div>

@endsection