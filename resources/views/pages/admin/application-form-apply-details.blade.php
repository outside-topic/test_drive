@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Application Summary</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/admin/application-form-apply-list" class="text-decoration-none">Applications</a>
                    </li>
                </ol>
            </nav>
        </div>
        <a href="/admin/application-form-apply-list"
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
                    <img src="https://ui-avatars.com/api/?name={{ $applicationformapply->name }}&background=0284c7&color=fff&rounded=true&size=100" alt="Applicant" class="rounded-circle shadow-sm border border-light border-4">
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-start w-100 flex-wrap">
                            <div>
                                <h3 class="fw-bold text-dark mb-1">{{ $applicationformapply->name }}</h3>
                                <p class="text-muted mb-2"><i class="bi bi-envelope me-1"></i> {{ $applicationformapply->email }}</p>
                            </div>
                            @if ($applicationformapply->status)
                                <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill fs-6"><i class="bi bi-check me-1"></i> Done</span>
                            @else
                                <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill fs-6"><i class="bi bi-clock-history me-1"></i> Pending Review</span>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap gap-4 mt-3">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Whatsapp</small>
                                <span class="fw-medium text-dark">{{ $applicationformapply->whatsapp }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Location</small>
                                <span class="fw-medium text-dark">{{ $applicationformapply->country }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-semibold"
                                    style="font-size:0.7rem; letter-spacing:0.5px;">Date Applied</small>
                                <span class="fw-medium text-dark">{{ $applicationformapply->user_time->format('D m, Y') }} / {{ $applicationformapply->user_timezone }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Academic Information</h5>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-medium">Requested Program:</div>
                        <div class="col-sm-8 fw-semibold text-primary"><a href="/course/{{ $applicationformapply->course->id }}/{{ $applicationformapply->course->slug }}">{{ $applicationformapply->course->name }}</a></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-medium">Prior Education:</div>
                        <div class="col-sm-8 text-dark d-flex flex-wrap gap-2">
                            @foreach ($applicationformapply->education as $edu)
                                <div class="pill bg-dark py-1 px-2 text-white" style="border-radius: 5px;">{{$edu}}</div>
                            @endforeach
                        </div>
                    </div>
                    

                    <h5 class="fw-bold mb-4 mt-5 text-dark border-bottom pb-2">Work Experience</h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-medium">Designation:</div>
                            <div class="col-sm-8 fw-semibold">{{ $applicationformapply->designation }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-medium">Work Experience:</div>
                            <div class="col-sm-8 fw-semibold">{{ $applicationformapply->work_experience }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-medium">Organization:</div>
                            <div class="col-sm-8 fw-semibold">{{ $applicationformapply->organization }}</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Right Column: Admin Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 position-sticky" style="top: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Admin Actions</h6>
                </div>
                <div class="card-body p-4 pt-2">
                    <p class="small text-muted mb-4">
                        {{ $applicationformapply->note }}    
                    </p>

                    <div class="d-grid gap-3">
                        <x-forms.form method="POST" action="/admin/application-form-apply/{{ $applicationformapply->id }}/status-toggle">
                            @method("PATCH")
                            @if ($applicationformapply->status)
                                <button class="btn btn-danger w-100 d-flex justify-content-center align-items-center shadow-sm py-2"><i class="bi bi-timer me-2 fs-5"></i> Mark Pending
                                </button>
                            @else
                                <button class="btn w-100 btn-success d-flex justify-content-center align-items-center shadow-sm py-2"><i class="bi bi-check-circle-fill me-2 fs-5"></i> Approve Application
                                </button>
                            @endif
                        </x-forms.form>
                    </div>

                    <hr class="my-4 border-light">
                    <x-forms.form method="POST" action="/admin/application-form-apply/{{ $applicationformapply->id }}/save-note">
                        @method("PATCH")
                        <label class="fw-semibold text-dark small mb-2">Internal Note (Hidden from applicant)</label>
                        <textarea name="note" class="form-control bg-light mb-3" rows="3" placeholder="Add remarks here..."></textarea>
                        <button type="submit" class="btn btn-sm btn-secondary w-100">Save Note</button>
                    </x-forms.form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
