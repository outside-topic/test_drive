@extends('components.layouts.admin-layout')

@section('content')

<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="col-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-4 px-4 px-md-5">
                    <h5 class="fw-bold text-dark mb-0">Add Course Brochure</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <x-forms.form enctype="multipart/form-data" method="POST" action="/admin/course-brochure/{{ $coursebrochure->id }}/update">
                        @method('PATCH')                     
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

</div>

@endsection