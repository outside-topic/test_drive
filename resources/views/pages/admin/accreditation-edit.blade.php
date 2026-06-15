@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Edit Accreditation</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/admin/accreditation-list"  class="text-decoration-none">Accreditations</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add New</li>
                </ol>
            </nav>
        </div>
        <a href="/admin/accreditation-list"
            class="btn btn-outline-secondary d-flex align-items-center px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <div class="row">
        <div class="col-lg-10 col-xl-8 mx-auto">
            <x-forms.form method="POST" action="/admin/accreditation/{{ $accreditation->id }}/update">
                @method("PATCH")
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5">
                        <h5 class="fw-bold text-dark mb-0">Accreditation Details</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Accreditation Title</label>
                            <input name="title" value="{{ $accreditation->title }}" type="text" class="form-control bg-light" placeholder="e.g. ASIC UK Accreditation" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Organization Website (URL)</label>
                            <input name="url" type="url" value="{{ $accreditation->url }}" class="form-control bg-light" placeholder="https://www.asic.org.uk">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Description</label>
                            <textarea name="description" class="form-control bg-light" rows="5" placeholder="Enter detailed information about this accreditation or partnership..." required>{{ $accreditation->description }}</textarea>
                        </div>

                       

                        <div class="mb-3">
                            <div class="form-check form-switch p-0 d-flex justify-content-between align-items-center rounded bg-light border p-3">
                                <div>
                                    <label class="form-check-label fw-semibold text-dark mb-1" for="statusSwitch">Publish Status</label>
                                    <div class="small text-muted">Make this accreditation visible to the public immediately.</div>
                                </div>
                                <input name="status" class="form-check-input fs-4 ms-0 mt-0" type="checkbox" role="switch" id="statusSwitch" {{ $accreditation->status ? "checked" : "" }}>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer bg-white border-0 py-4 px-4 px-md-5 d-flex justify-content-end gap-3 border-top">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">Save Accreditation</button>
                    </div>
                </div>
            </x-forms.form>

            <x-forms.form class="bg-white mt-4 p-4" method="POST" action="/admin/accreditation/{{ $accreditation->id }}/update-logo" enctype="multipart/form-data">
                @method("PATCH")
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Logo / Badge Image</label>
                            <label for="logoInput" style="cursor: pointer;" class="border w-100 border-2 border-dashed rounded p-5 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-2"></i>
                                <p class="mb-1 fw-medium text-dark">Click to upload or drag and drop</p>
                                <p class="small text-muted mb-0">SVG, PNG, or WEBP transparent logo (max. 2MB)</p>
                                <input type="file" name="logo" id="logoInput" hidden />
                            </label>
                        </div>
                    
                <div>
                    <img src="{{ asset("storage/" . $accreditation->logo) }}" style="width: 80px; height: auto; object-fit: contain;" class="mx-auto my-4" />
                </div>
                <div class="card-footer bg-white border-0 py-4 px-4 px-md-5 d-flex justify-content-end gap-3 border-top">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">Change Image</button>
                </div>
            </x-forms.form>
        </div>
    </div>

</div>

@endsection
