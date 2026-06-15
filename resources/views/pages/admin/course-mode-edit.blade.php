@extends('components.layouts.admin-layout')

@section('content')

{{-- @php
    
    dd($courseMode->name)
@endphp --}}

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Course Modes</h2>
        <p class="text-muted small mb-0">Define learning delivery methods (Self-Paced, Online, Offline, etc.).</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Left Column: Add Form -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Edit Mode</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form method="POST" action="/admin/course-mode/{{ $coursemode->id }}/update">
                        @method("PATCH")
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Mode Title</label>
                            <input name="name" type="text" value="{{ $coursemode->name }}" class="form-control bg-light" placeholder="e.g. Self-Paced" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Short Description</label>
                            <textarea name="description" class="form-control bg-light" rows="4" placeholder="Briefly describe what this learning mode entails...">{{$coursemode->description}}</textarea>
                        </div>
                        <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                            <span class="fw-semibold text-dark small">Status</span>
                            <div class="form-check form-switch m-0">
                                <input name="status" class="form-check-input" type="checkbox" role="switch" {{ $coursemode->status ? "checked" : ""}}>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Save Mode</button>
                    </x-forms.form>
                </div>
            </div>
        </div>

    </div>

</div>


@endsection
