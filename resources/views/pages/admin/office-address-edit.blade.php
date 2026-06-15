@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Office Address</h2>
        <p class="text-muted small mb-0">Add and manage Office Address.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Left Column: Add Form -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add New Address</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form method="POST" action="/admin/office-address/{{ $officeaddress->id }}/update" enctype="multipart/form-data">
                        @method("PATCH")
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Office Name</label>
                            <input type="text" name="office_name" value="{{ $officeaddress->office_name }}" class="form-control bg-light" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Address</label>
                            <input type="text" value="{{ $officeaddress->address }}" name="address" class="form-control bg-light" placeholder="">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Email</label>
                            <input type="text" name="email" value="{{ $officeaddress->email }}" class="form-control bg-light" placeholder="">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 1</label>
                            <input type="text" value="{{ $officeaddress->phone_1 }}" name="phone_1" class="form-control bg-light" placeholder="Phone 1">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 2</label>
                            <input type="text" value="{{ $officeaddress->phone_2 }}" name="phone_2" class="form-control bg-light" placeholder="Phone 2">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 3</label>
                            <input type="text" value="{{ $officeaddress->phone_3 }}" name="phone_3" class="form-control bg-light" placeholder="Phone 3">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Country Flag</label>
                            <br>
                            <label for="image" class="border border-2 border-dashed rounded p-4 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2"></i>
                                <p class="small text-dark fw-medium mb-1">Upload Logo</p>
                                <p class="small text-muted mb-0" style="font-size: 0.75rem;">PNG, JPG, SVG up to 2MB</p>
                                <input id="image" name="image" type="file" accept="image/*" hidden>
                            </label>
                        </div>

                        <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                            <span class="fw-semibold text-dark small">Status</span>
                            <div class="form-check form-switch m-0">
                                <input name="status" class="form-check-input" type="checkbox" role="switch" {{ $officeaddress->status ? 'checked' : '' }}>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Update Address</button>
                    </x-forms.form>
                </div>
            </div>
        </div>

        
    </div>

</div>

@endsection
