@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Courses & Programs</h2>
            <p class="text-muted small mb-0">Manage university curriculum and degrees</p>
        </div>
        <a href="/admin/add-course" class="btn btn-primary d-flex align-items-center px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Add New Course
        </a>
    </div>

    <!-- Courses Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search courses...">
                        </div>
                    </form>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> Course Level
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">All Levels</a></li>
                            <li><a class="dropdown-item" href="#">Bachelor's</a></li>
                            <li><a class="dropdown-item" href="#">Master's</a></li>
                            <li><a class="dropdown-item" href="#">Doctorate</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">Course Details</th>
                                    <th>Level</th>
                                    <th>Duration</th>
                                    <th>University</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                @foreach ($courses as $course)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-circle bg-primary-soft text-primary me-3"
                                                    style="width:40px; height:40px;">
                                                    <i class="bi bi-bank"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-semibold text-dark">{{ $course->name }}</h6>
                                                    <small class="text-muted">ID: {{ $course->category->name }}-{{ $course->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-purple-soft text-purple px-2 py-1 rounded-pill"
                                                style="color: #6366f1; background-color: #e0e7ff;">Level - {{ $course->level }}</span>
                                        </td>
                                        <td>{{ $course->duration }} Months</td>
                                        <td>
                                            {{ $course->university->name }}
                                        </td>
                                        <td>
                                            @if ($course->status)                                             
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Active</span>
                                            @else
                                                <span class="badge bg-secondary text-whtie px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <x-forms.form method="POST" action="/admin/course/{{ $course->id }}/toggle-featured">
                                                    @method("PATCH")
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Feature">
                                                        @if ($course->featured)
                                                            <i class="bi bi-star-fill"></i>
                                                        @else
                                                            <i class="bi bi-star"></i>
                                                        @endif
                                                    </button>
                                                </x-forms.form>
                                                <a href="/admin/course/{{ $course->id }}/edit" class="btn btn-sm btn-outline-primary" title="Edit"><i  class="bi bi-pencil-square"></i></a>
                                                <x-forms.form method="POST" action="/admin/course/{{ $course->id }}/delete">
                                                    @method("DELETE")
                                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                </x-forms.form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center border-top">
                    {{ $courses->links("vendor.pagination.customized-bootstrap-1") }}
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
