@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Applications Review</h2>
            <p class="text-muted small mb-0">Manage and evaluate incoming student applications</p>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search applicants...">
                        </div>
                    </form>
                    
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Date Submitted</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($contacts as $contact)                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ $contact->name }}&background=random&color=fff&rounded=true"
                                                    alt="User" class="rounded-circle me-3" width="36" height="36">
                                                <h6 class="mb-0 fw-semibold text-dark">{{ $contact->name }}</h6>
                                            </div>
                                        </td>
                                        <td>{{ $contact->email }}</td>
                                        <td><span class="text-dark fw-medium">{{ $contact->message }}</span></td>
                                        <td class="text-muted small">{{ $contact->user_time->format('d M, Y') }}({{ $contact->user_timezone }})</td>
                                        
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <form method="POST" action="/admin/contact/{{ $contact->id }}/delete">
                                                    @method("DELETE")
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <h5>There are no contacts</h5>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $contacts->links('vendor.pagination.customized-bootstrap-1') }}
            </div>
        </div>
    </div>

</div>

@endsection
