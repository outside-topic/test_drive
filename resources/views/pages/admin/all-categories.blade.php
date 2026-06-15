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
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add Category</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form method="POST" action="/admin/add-category">
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Category Name</label>
                            <input name="name" value="{{ old("name") }}" type="text" class="form-control bg-light" placeholder="e.g. Business Administration" required>
                        </div>
                                              
                        <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                            <span class="fw-semibold text-dark small">Active Status</span>
                            <div class="form-check form-switch m-0">
                                <input name="status" class="form-check-input" type="checkbox" role="switch" checked>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Save Category</button>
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
                            <input type="text" class="form-control bg-light border-0" placeholder="Search categories...">
                        </div>
                    </form>
                    <span class="text-muted small">Total {{ $categories->count() }} Categories</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table text-nowrap">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">Category Name</th>
                                    <th>Item Count</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)                                  
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <h6 class="mb-0 fw-semibold text-dark">{{ $category->name }}</h6>
                                            </div>
                                        </td>
                                        <td><span class="fw-medium text-dark">12 Courses</span></td>
                                        <td>
                                            @if ($category->status)                                             
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Active</span>
                                            @else
                                                <span class="badge bg-secondary text-white px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <a class="btn btn-sm btn-outline-primary" href="/admin/category/{{ $category->id }}/edit" title="Edit"><i class="bi bi-pencil-square"></i>
                                                </a>
                                                <x-forms.form method="POST" action="/admin/category/{{$category->id}}/delete">
                                                    @method("DELETE")                                           
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i>
                                                    </button>
                                                </x-forms.form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</div>

@endsection
