@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Partner Application List</h2>
            <p class="text-muted small mb-0">Manage and evaluate partner application list</p>
        </div>
        {{-- <div class="d-flex gap-3 flex-wrap">
            <a href="javascript:void(0)" class="btn export_csv btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> CSV</a>
            <a href="javascript:void(0)" class="btn export_excel btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> Excel</a>
            <a href="javascript:void(0)" class="btn export_pdf btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> PDF</a>
        </div> --}}
    </div>

    <!-- Applications Table -->
    
    <div class="row">

        <div class="d-flex flex-wrap align-items-center justify-content-between">
            {{-- <x-forms.form method="GET">
                <x-utilities.two-date-filter />
            </x-forms.form>
            <div>
                <a class="btn bg-info-soft border border-danger" href="/admin/request-info-list">Reset Filter</a>
            </div> --}}
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    {{-- <form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search applicants...">
                        </div>
                    </form> --}}
                    {{-- <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> Status Filter
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item status-filter" href="/admin/request-info-list">All</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="pending">Pending</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="processed">Processed</a></li>
                        </ul>
                    </div> --}}
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Name</th>
                                    <th>Organization</th>
                                    <th>Date Submitted</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- {{ dd($requestInfoApplications) }} --}}
                                @foreach ($partnerApplicationList as $partner)                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ $partner->fullname }}&background=random&color=fff&rounded=true" alt="User" class="rounded-circle me-3" width="36" height="36">
                                                <h6 class="mb-0 fw-semibold text-dark">{{ $partner->fullname }}</h6>
                                            </div>
                                        </td>
                                        <td><span class="text-dark fw-medium">{{ $partner->organization }}</span></td>
                                        <td class="text-muted small">{{ $partner->created_at->format("M d, Y") }}</td>
                                       
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">                                                
                                                <a href="/admin/partner-application/{{ $partner->id }}" class="btn btn-sm btn-outline-primary" title="Details"><i class="bi bi-eye"></i></a>
                                                <form action="/admin/partner-application/{{ $partner->id }}/delete" method="POST">
                                                    @method("DELETE")
                                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $partnerApplicationList->links("vendor.pagination.customized-bootstrap-1") }}
            </div>
        </div>
    </div>

</div>

@endsection