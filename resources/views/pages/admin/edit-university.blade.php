@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Partner Universities</h2>
        <p class="text-muted small mb-0">Add and manage partnering educational institutions.</p>
    </div>

    <div class="row g-4">
        <!-- Left Column: Add Form -->
        <div class="col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Edit University Information</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">

                    <x-forms.form method="POST" action="/admin/university/{{ $university->id }}/update">
                        @method("PATCH")
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">University Name</label>
                            <input name="name" value="{{ $university->name }}" type="text" class="form-control bg-light" placeholder="e.g. Oxford University" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Country</label>
                            <select name="country" class="form-select bg-light" required>
                                <option value="" selected disabled>Select Country</option>
                                <option {{ $university->country === "UK" ? "selected" : "" }} value="UK">United Kingdom</option>
                                <option {{ $university->country === "USA" ? "selected" : "" }} value="USA">United States</option>
                                <option {{ $university->country === "FR" ? "selected" : "" }} value="USA" value="FR">France</option>
                                <option {{ $university->country === "AU" ? "selected" : "" }} value="AU">Australia</option>
                                <option {{ $university->country === "DE" ? "selected" : "" }} value="DE">Germany</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Website URL</label>
                            <input value="{{ $university->url }}" name="url" type="url" class="form-control bg-light" placeholder="https://www.example.edu">
                        </div>

                        

                        <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                            <span class="fw-semibold text-dark small">Status</span>
                            <div class="form-check form-switch m-0">
                                <input name="status" class="form-check-input" type="checkbox" role="switch" {{  $university->status ? "checked" : "" }}>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Update Info</button>

                    </x-forms.form>

                    <hr>
                    <div class="mt-4 pt-5 w-100"></div>

                    <x-forms.form method="POST" action="/admin/university/{{ $university->id }}/update-image" enctype="multipart/form-data">
                        @method("PATCH")
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">University Logo</label>
                            <label for="logoinput" class="border w-100 border-2 border-dashed rounded p-4 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2"></i>
                                <p class="small text-dark fw-medium mb-1">Upload Logo</p>
                                <p class="small text-muted mb-0" style="font-size: 0.75rem;">PNG, JPG, SVG up to 2MB</p>
                                <input id="logoinput" name="logo" type="file" accept="image/*" hidden>
                            </label>
                        </div>

                        <img src="{{ asset("/storage/" . $university->logo) }}" class="mb-4 mx-auto" style="width: 200px; height: auto" />

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Change Logo</button>

                    </x-forms.form>

                </div>
            </div>

            
        </div>

        
    </div>

</div>

@endsection
