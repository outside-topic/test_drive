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
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add New University</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">

                    <x-forms.form method="POST" action="/admin/add-university" enctype="multipart/form-data">

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">University Name</label>
                            <input name="name" value="{{ old("name") }}" type="text" class="form-control bg-light" placeholder="e.g. Oxford University" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Country</label>
                            <select name="country" class="form-select bg-light" required>
                                <option value="" selected disabled>Select Country</option>
                                <option value="UK">United Kingdom</option>
                                <option value="USA">United States</option>
                                <option value="FR">France</option>
                                <option value="AU">Australia</option>
                                <option value="DE">Germany</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Website URL</label>
                            <input value="{{ old("url") }}" name="url" type="url" class="form-control bg-light" placeholder="https://www.example.edu">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">University Logo</label>
                            <label for="logoinput" class="border w-100 border-2 border-dashed rounded p-4 text-center bg-light">
                                <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2"></i>
                                <p class="small text-dark fw-medium mb-1">Upload Logo</p>
                                <p class="small text-muted mb-0" style="font-size: 0.75rem;">PNG, JPG, SVG up to 2MB</p>
                                <input id="logoinput" name="logo" type="file" accept="image/*" hidden>
                            </label>
                        </div>

                        <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                            <span class="fw-semibold text-dark small">Status</span>
                            <div class="form-check form-switch m-0">
                                <input name="status" class="form-check-input" type="checkbox" role="switch" checked>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Save University</button>

                    </x-forms.form>

                </div>
            </div>
        </div>

        <!-- Right Column: Data Table -->
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:250px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control bg-light border-0"
                                placeholder="Search universities...">
                        </div>
                    </form>
                    <span class="text-muted small">Total 4 Universities</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table text-nowrap">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">University Details</th>
                                    <th>Website</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody> 

                                @foreach ($universities as $university)                                    
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center" style="width: 80px;">
                                                <img src="{{ asset("/storage/" . $university->logo) }}"
                                                    alt="Logo" class="me-3" style="width: 100%; height: auto; object-fit: contain;">
                                                <div>
                                                    <h6 class="mb-0 fw-semibold text-dark">{{ $university->name }}</h6>
                                                    <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $university->country }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><a target="_blank" href="{{ $university->url }}" class="text-primary small text-decoration-none">{{ $university->url }}</a></td>
                                        <td>
                                            @if($university->status)
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Active</span>
                                            @else
                                                <span class="badge bg-secondary text-white px-2 py-1 rounded-pill"><i
                                                class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i>
                                            Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <a href="/admin/university/{{ $university->id }}/edit" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i>
                                                </a>
                                                <x-forms.form method="POST" action="/admin/university/{{ $university->id }}/delete">
                                                    @method("DELETE")
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                </x-forms.form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-center border-top">
                    <a href="#" class="btn btn-sm btn-light">Load More <i class="bi bi-arrow-down ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
