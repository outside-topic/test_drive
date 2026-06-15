@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Course Brochures</h2>
                <p class="text-muted small mb-0">Organize and manage structural categories for your programs.</p>
            </div>
        </div>
        <div class="col-md-6">
            <a href="/admin/common-brochures" class="btn btn-warning">Common Brochure</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Add Form -->
        <div class="col-xl-6 col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add Course Brochure</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form enctype="multipart/form-data" method="POST" action="/admin/course-brochure">
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Course</label>
                            <select name="course_id" class="form-select" aria-label="Default select example">
                                <option selected>Select Course</option>
                                @foreach ($courses as $course)                                    
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Brochure</label>
                            <input type="file" name="brochure" class="form-control bg-light" placeholder="e.g. Business Administration" required>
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
                <div class="card-header bg-white border-1 border-bottom bg-warning-soft py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                   <p>Brochure List</p>
                   <p>Total Brochure: {{ $brochures->count() }}</p>
                </div>
                <div class="card-body p-0 text-center pt-3">
                    @forelse ($brochures as $brochure)
                    
                       <div class="border-1 border-bottom border-dotted">
                            <p>{{ $brochure->course->name }}</p>
                            <div class="actions d-flex flex-wrap justify-content-center mb-1 gap-1">
                                <a href="/admin/course-brochure/{{ $brochure->id }}/brochure-view" class="btn btn-primary btn-sm" title="view"><i class="bi bi-eye-fill"></i></a>
                                <a href="/admin/course-brochure/{{ $brochure->id }}/edit" class="btn btn-info btn-sm" title="change"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="/admin/course-brochure/{{ $brochure->id }}">
                                    @method("DELETE")
                                    @csrf
                                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </div>
                       </div>
                    @empty
                       <h5>No course brochures</h5>
                    @endforelse
                </div>
                {{ $brochures->links('vendor.pagination.customized-bootstrap-1') }}
            </div>
        </div>
    </div>

</div>

@if (session('error'))
    <x-utilities.customized-alert-box :message="session('error')" />
@endif

@endsection