@extends('components.layouts.admin-layout')

@section('content')

<div class="container-fluid px-4 py-2 main-dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="h4 fw-bold mb-1">Applications Review</h2>
            <p class="text-muted small mb-0">Manage and evaluate incoming student applications</p>
        </div>
        <div>
            <a href="javascript:void(0)" class="btn export_excel btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> Excel</a>
            <a href="javascript:void(0)" class="btn export_csv btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> CSV</a>
            <a href="javascript:void(0)" class="btn export_pdf btn-outline-secondary btn-sm shadow-sm me-2 bg-white-soft"><i class="bi bi-download"></i> PDF</a>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="row">

        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <x-forms.form method="GET">
                <x-utilities.two-date-filter />
            </x-forms.form>
            <div>
                <a class="btn bg-info-soft border border-danger" href="/admin/application-form-apply-list">Reset Filter</a>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <form class="d-flex search-form" style="max-width:300px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" placeholder="Search applicants...">
                        </div>
                    </form>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> Status Filter
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="#">All</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="pending">Pending</a></li>
                            <li><a class="dropdown-item status-filter" href="#" data-status="processed">Processed</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Name</th>
                                    <th>Course Requested</th>
                                    <th>Date Submitted</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($applications as $app)                                    
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ $app->name }}&background=random&color=fff&rounded=true" alt="User" class="rounded-circle me-3" width="36" height="36">
                                                <h6 class="mb-0 fw-semibold text-dark">{{ $app->name }}</h6>
                                            </div>
                                        </td>
                                        <td><span class="text-dark fw-medium">{{ $app->course->name }}</span></td>
                                        <td class="text-muted small">{{ $app->user_time->format('d M, Y') }}</td>
                                        <td>
                                            @if ($app->status)
                                                <span class="badge bg-success-soft text-success px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Processed</span>
                                            @else
                                                <span class="badge bg-warning-soft text-warning px-2 py-1 rounded-pill"><i class="bi bi-circle-fill small me-1" style="font-size:0.4rem"></i> Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                @if ($app->status)
                                                    <button class="btn btn-sm btn-outline-success disabled" title="Mark Done"><i class="bi bi-check-lg"></i></button>
                                                @else
                                                    <x-forms.form method="POST" action="/admin/application-form-apply/{{ $app->id }}/status-toggle">
                                                        @method("PATCH")
                                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Mark Done"><i class="bi bi-check-lg"></i></button>
                                                    </x-forms.form>
                                                @endif
                                                <a href="/admin/application-form-apply/{{ $app->id }}/details" class="btn btn-sm btn-outline-primary" title="Details"><i class="bi bi-eye"></i></a>
                                                <x-forms.form method="POST" action="/admin/application-form-apply/{{ $app->id }}/destroy">
                                                    @method("DELETE")
                                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i>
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
                {{ $applications->links('vendor.pagination.customized-bootstrap-1') }}
            </div>
        </div>
    </div>
</div>



@push("js")
    <script>
        
        const queryString = window.location.search;
        const params = new URLSearchParams(queryString);
        // export file in excel
        function exportExcel() {

            // let from = urlParams.get('start_date');
            // let to = urlParams.get('end_date');
            // if (from) params.append('from', from);
            // if (to) params.append('to', to);
            // console.log(params.toString())
            
            const url = "{{ url('/admin/application-form-apply/export-excel') }}" + (params.toString() ? '?' + params.toString() : '');
            // console.log(url); // now inside function ✅
            window.location.href = url;
        }

        // export file in csv
        function exportCsv(){
            const url = "{{ url('/admin/application-form-apply/export-csv') }}" + (params.toString() ? '?' + params.toString() : '')
            window.location.href = url;
        }

        // export file in pdf
        function exportPdf(){
            const url = "{{ url('/admin/application-form-apply/export-pdf') }}" + (params.toString() ? '?' + params.toString() : '')
            window.location.href = url;
        }

        document.querySelector('.export_excel').addEventListener('click', exportExcel)
        document.querySelector('.export_csv').addEventListener('click', exportCsv)
        document.querySelector('.export_pdf').addEventListener('click', exportPdf)

    </script>
@endpush

@endsection