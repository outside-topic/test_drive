@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Application Summary</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/admin/application-list" class="text-decoration-none">Applications</a></li>
                </ol>
            </nav>
        </div>
        <a href="/admin/application-list"
            class="btn btn-outline-secondary d-flex align-items-center px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <div class="row g-4">
        <!-- Left Column: Applicant Overview & Details -->
        <div class="col-lg-8">
            <!-- Applicant Profile Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 d-flex align-items-start border-bottom flex-column flex-md-row gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ $partnerapplication->fullname }}&background=0284c7&color=fff&rounded=true&size=100"
                        alt="Applicant" class="rounded-circle shadow-sm border border-light border-4">
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-start w-100 flex-wrap">
                            <div>
                                <h3 class="fw-bold text-dark mb-1">{{ $partnerapplication->fullname }}</h3>
                                <p class="text-muted mb-2"><i class="bi bi-envelope me-1"></i> {{ $partnerapplication->email }}</p>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-4 mt-3">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Phone</small>
                                <span class="fw-medium text-dark">{{ $partnerapplication->phone }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Location</small>
                                <span class="fw-medium text-dark">{{ $partnerapplication->country }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Date Applied</small>
                                <span class="fw-medium text-dark">{{ $partnerapplication->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Representative Information</h5>

                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-medium">Name:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->fullname }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Email:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->email }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Phone:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->phone }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Country:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->country }} </div>
                    </div>                    

                </div>

                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Representative Information</h5>

                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-medium">Organization:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->organization }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Type of Business:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->business_type }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Address:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->address }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Website:</div>
                        <div class="col-sm-8 text-dark"> {{ $partnerapplication->website }} </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-medium">Partnership Reason:</div>
                        <div class="col-sm-8 text-dark p-2 bg-light"> {{ $partnerapplication->partnership_reason }} </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Right Column: Admin Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 position-sticky" style="top: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Admin Actions</h6>
                    <hr class="my-4 border-light">
                    
                </div>                

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
