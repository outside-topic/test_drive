@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Office Address</h2>
        <p class="text-muted small mb-0">Add and manage Office Address.</p>
    </div>

    <div class="row g-4">
        <!-- Left Column: Add Form -->
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add New Address</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form method="POST" action="/admin/add-address" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Office Name</label>
                            <input type="text" name="office_name" class="form-control bg-light" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Address</label>
                            <input type="text" name="address" class="form-control bg-light" placeholder="">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Email</label>
                            <input type="text" name="email" class="form-control bg-light" placeholder="">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 1</label>
                            <input type="text" name="phone_1" class="form-control bg-light" placeholder="Phone 1">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 2</label>
                            <input type="text" name="phone_2" class="form-control bg-light" placeholder="Phone 2">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Phone 3</label>
                            <input type="text" name="phone_3" class="form-control bg-light" placeholder="Phone 3">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Country Flag</label>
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
                                <input name="status" class="form-check-input" type="checkbox" role="switch" checked>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Save Address</button>
                    </x-forms.form>
                </div>
            </div>
        </div>

        <!-- Right Column: Data Table -->
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div
                    class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:250px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control bg-light border-0"
                                placeholder="Search universities...">
                        </div>
                    </form>
                    <span class="text-muted small">Total {{ $addesses->count() }} Offices</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table text-nowrap">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">University Details</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($addesses as $addr)                                    
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('storage/'.$addr->image) }}"
                                                    alt="Logo" class="rounded border me-3" width="40" height="40">
                                                <div>
                                                    <h6 class="mb-0 fw-semibold text-dark">{{ $addr->office_name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                    
                                        <td>
                                            @if ($addr->status)                                                
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Active</span>
                                            @else
                                                <span class="badge bg-secondary-soft text-secondary px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <a href="/admin/office-address/{{ $addr->id }}/details" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-eye"></i></a>
                                                <a href="/admin/office-address/{{ $addr->id }}/edit" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                <x-forms.form method="POST" action="/admin/office-address/{{ $addr->id }}/delete">
                                                    @method("DELETE")
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                </x-forms.form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <h5>There are no addresses added.</h5>
                                @endforelse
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
