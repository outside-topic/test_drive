@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Application Summary</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/admin/address-list" class="text-decoration-none">Applications</a></li>
                </ol>
            </nav>
        </div>
        <a href="/admin/address-list"
            class="btn btn-outline-secondary d-flex align-items-center px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <div class="row g-4">
        <!-- Left Column: Applicant Overview & Details -->
        <div class="col-12">
            <!-- Applicant Profile Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 d-flex align-items-start border-bottom flex-column flex-md-row gap-4">
                    <img src="{{ asset('storage/'.$officeaddress->image) }}" alt="Applicant" class="shadow-sm border border-light border-4" style="height: 40px; width: 40px; border-radius: 50%; object-fit: cover;">
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-start w-100 flex-wrap">
                            <div>
                                <h3 class="fw-bold text-dark mb-1">{{ $officeaddress->office_name }}</h3>
                                <p class="text-muted mb-2"><i class="bi bi-envelope me-1"></i>
                                    {{ $officeaddress->email }}</p>
                            </div>
                            @if ($officeaddress->status)
                                <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill fs-6"><i class="bi bi-clock-history me-1"></i> Active</span>
                            @else
                                <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill fs-6"><i class="bi bi-clock-history me-1"></i> Inactive </span>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap justify-content-between gap-4 mt-3">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Phone</small>
                                <span class="fw-medium text-dark">{{ $officeaddress->office_1 }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Date Applied</small>
                                    <span class="fw-medium text-dark">Oct 26, 2026</span>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-4">
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Location</small>
                                <span class="fw-medium text-dark">{{ $officeaddress->address }}</span>
                            </div>
                    </div>
                </div>

                
            </div>
        </div>

        
    </div>

</div>

@endsection
