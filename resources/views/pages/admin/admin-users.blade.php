@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Admin Users</h2>
            <p class="text-muted small mb-0">Manage system administrators and their permissions</p>
        </div>
        <a href="{{ url("/admin/add-admin") }}" class="btn btn-primary d-flex align-items-center px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Add New Admin
        </a>
    </div>

    <!-- Admin Users Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search admins...">
                        </div>
                    </form>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">All Roles</a></li>
                            <li><a class="dropdown-item" href="#">Super Admin</a></li>
                            <li><a class="dropdown-item" href="#">Editor</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">Administrator</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $user)                                   
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff&rounded=true"
                                                    alt="Admin" class="rounded-circle me-3" width="40" height="40">
                                                <div>
                                                    <h6 class="mb-0 fw-semibold text-dark">{{ $user->name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="text-muted">{{ $user->email }}</span></td>
                                        <td><span class="badge bg-primary-soft text-primary px-2 py-1 rounded-pill"> {{ $user->role }} </span></td>
                                        <td><span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.5rem"></i>Active</span></td>
                                        
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-link text-danger disabled">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center border-top">
                    <span class="text-muted small">Showing 1 to 4 of 4 entries</span>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active" aria-current="page"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
