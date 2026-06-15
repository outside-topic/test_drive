@extends('components.layouts.admin-layout')

@section('content')


<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Course Categories</h2>
        <p class="text-muted small mb-0">Organize and manage structural categories for your programs.</p>
    </div>

    <div class="row g-4">
        <!-- Left Column: Add Form -->
        <div class="col-xl-6 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add Common Brochure</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form enctype="multipart/form-data" method="POST" action="/admin/common-brochures">
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Brochure</label>
                            <input type="file" name="brochure_src" class="form-control bg-light" placeholder="e.g. Business Administration" required>
                        </div>
                        <input name="use_for" value="about" hidden>
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Upload Brochure</button>
                    </x-forms.form>
                </div>
            </div>
        </div>

        <!-- Right Column: Data Table -->
        <div class="col-xl-6 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                   
                </div>
                <div class="card-body p-0 text-center">
                    @if ($brochures)                        
                        <a class="btn btn-primary" href="/admin/common-brochure/{{ $brochures->id }}/preview" target="_blank"> Show The Brochure</a>
                    @endif
                </div>
                
            </div>
        </div>
    </div>

</div>


@endsection
