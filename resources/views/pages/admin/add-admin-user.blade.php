@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Add New Admin</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="admin-list.html" class="text-decoration-none">Admin Users</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Add New</li>
                </ol>
            </nav>
        </div>
        <a href="admin-list.html" class="btn btn-outline-secondary d-flex align-items-center px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <!-- Add Admin Form Card -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold mb-4 text-dark">Administrator Details</h5>

                    <x-forms.form method="POST" action="/admin/add-admin">
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-medium text-muted small">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                                    <input value="{{ old('name') }}" name="name" type="text" class="form-control bg-light border-start-0 ps-0" placeholder="e.g. John" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                                <input value="{{ old('email') }}" name="email" type="email" class="form-control bg-light border-start-0 ps-0" placeholder="admin@university.edu" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Temporary Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="bi bi-key text-muted"></i></span>
                                    <input name="password" type="password" class="form-control bg-light border-start-0 ps-0"  placeholder="••••••••" required>
                                    <button class="btn btn-outline-secondary border-start-0 bg-white" type="button"><i
                                            class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Confirm Password</label>
                                <input name="password_confirmation" type="password" class="form-control bg-light" placeholder="••••••••" required>
                            </div>
                        </div>

                        <hr class="my-4 border-light">
                        <h5 class="fw-bold mb-4 text-dark">Role & Permissions</h5>

                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Select Role</label>
                            <select name="role" class="form-select bg-light" aria-label="Role select" required>
                                <option selected disabled value="">Choose a designated role...</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch p-0 d-flex justify-content-between align-items-center rounded bg-light border p-3">
                                <div>
                                    <label class="form-check-label fw-semibold text-dark mb-1" for="emailNotifySwitch">Send Welcome Email</label>
                                    <div class="small text-muted">Automatically send login credentials and instructions.
                                    </div>
                                </div>
                                <input class="form-check-input fs-4 ms-0 mt-0" type="checkbox" role="switch" id="emailNotifySwitch" checked>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-5">
                            <button type="reset" class="btn btn-light px-4">Cancel</button>
                            <button type="submit" class="btn btn-primary px-5 shadow-sm">Save Administrator</button>
                        </div>
                    </x-forms.form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
