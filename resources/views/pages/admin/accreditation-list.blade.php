@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Accreditations & Partnerships</h2>
            <p class="text-muted small mb-0">Manage university accreditations, affiliations, and memberships</p>
        </div>
        <a href="/admin/add-accreditation" class="btn btn-primary d-flex align-items-center px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Add
        </a>
    </div>

    <!-- Accreditation Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <x-forms.form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search accreditations...">
                        </div>
                    </x-forms.form>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> Status Filter
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">All</a></li>
                            <li><a class="dropdown-item" href="#">Active</a></li>
                            <li><a class="dropdown-item" href="#">Pending</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">Logo</th>
                                    <th>Title</th>
                                    <th style="max-width:300px;">Description Extract</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($accreditations as $accr)                                  
                                    <tr>
                                        <td class="ps-4">
                                            <div class="bg-light p-2 rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <img src="{{ asset("storage/" . $accr->logo) }}" style="width: 100%; object-fit: contain;" />
                                            </div>
                                        </td>
                                        <td><span class="fw-semibold text-dark">{{ $accr->title }}</span></td>
                                        <td class="text-muted small text-truncate" style="max-width:300px;">{{ $accr->description }}</td>
                                        <td>
                                            @if($accr->status)                                               
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i>Active</span>
                                            @else
                                                <span class="badge bg-warning-soft text-warning px-2 py-1 rounded-pill"><i  class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <a href="/admin/accreditation/{{ $accr->id }}/edit" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                <x-forms.form method="POST" action="/admin/accreditation/{{ $accr->id }}/delete">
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
                
            </div>
        </div>
    </div>

</div>

@endsection
