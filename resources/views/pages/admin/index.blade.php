@extends('components.layouts.admin-layout')

@section('content')


<!-- Dashboard Content -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="h4 fw-bold mb-0">Dashboard Overview</h2>
        <div class="date-filter bg-white px-3 py-2 rounded-3 shadow-sm d-flex align-items-center border">
            <i class="bi bi-calendar3 text-primary me-2"></i>
            <span class="fw-medium small">Oct 1 - Oct 31, 2026</span>
            <i class="bi bi-chevron-down ms-3 small text-muted"></i>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted fw-semibold mb-0">Total Students</h6>
                        <div class="icon-box bg-primary-soft text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">1,248</h3>
                    <p class="mb-0 text-success small fw-medium">
                        <i class="bi bi-arrow-up-short"></i> 12.5% <span class="text-muted fw-normal">since last
                            month</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted fw-semibold mb-0">Active Courses</h6>
                        <div class="icon-box bg-success-soft text-success">
                            <i class="bi bi-journal-check"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">42</h3>
                    <p class="mb-0 text-success small fw-medium">
                        <i class="bi bi-arrow-up-short"></i> 3 <span class="text-muted fw-normal">new this week</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted fw-semibold mb-0">Revenue (Monthly)</h6>
                        <div class="icon-box bg-warning-soft text-warning">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">$84,500</h3>
                    <p class="mb-0 text-danger small fw-medium">
                        <i class="bi bi-arrow-down-short"></i> 2.1% <span class="text-muted fw-normal">since last
                            month</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-muted fw-semibold mb-0">New Applications</h6>
                        <div class="icon-box bg-info-soft text-info">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2">156</h3>
                    <p class="mb-0 text-success small fw-medium">
                        <i class="bi bi-arrow-up-short"></i> 8.4% <span class="text-muted fw-normal">since last
                            month</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Row -->
    <div class="row g-4 mb-4">
        <!-- Chart Placeholder -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Enrollment Statistics</h6>
                    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></button>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center bg-light rounded-bottom m-3"
                    style="min-height: 300px;">
                    <!-- Placeholder for an actual chart implementation like ChartJS -->
                    <div class="text-center text-muted">
                        <i class="bi bi-bar-chart-fill fs-1 mb-2"></i>
                        <p class="mb-0 fw-medium">Chart Visualization Data</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Traffic Sources</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-medium text-dark small">Organic Search</span>
                            <span class="text-muted small">60%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 60%"
                                aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-medium text-dark small">Social Media</span>
                            <span class="text-muted small">25%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-medium text-dark small">Direct</span>
                            <span class="text-muted small">10%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 10%"
                                aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-medium text-dark small">Referral</span>
                            <span class="text-muted small">5%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 5%" aria-valuenow="5"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recent Applications</h6>
                    <a href="#" class="btn btn-sm btn-link text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th class="ps-4">Applicant Name</th>
                                    <th>Course</th>
                                    <th>Date Submitted</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=John+Doe&background=random&color=fff&rounded=true"
                                                alt="User" class="rounded-circle me-3" width="36" height="36">
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">John Doe</h6>
                                                <small class="text-muted">john.doe@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>MBA in Tourism</td>
                                    <td>Oct 24, 2026</td>
                                    <td><span
                                            class="badge bg-warning-soft text-warning px-2 py-1 rounded-pill">Pending</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-primary rounded-circle"><i
                                                class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=Sarah+Smith&background=random&color=fff&rounded=true"
                                                alt="User" class="rounded-circle me-3" width="36" height="36">
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Sarah Smith</h6>
                                                <small class="text-muted">sarah.s@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Doctorate in Business</td>
                                    <td>Oct 23, 2026</td>
                                    <td><span
                                            class="badge bg-success-soft text-success px-2 py-1 rounded-pill">Approved</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-primary rounded-circle"><i
                                                class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=Michael+Ray&background=random&color=fff&rounded=true"
                                                alt="User" class="rounded-circle me-3" width="36" height="36">
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Michael Ray</h6>
                                                <small class="text-muted">m.ray@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>BBA in Management</td>
                                    <td>Oct 22, 2026</td>
                                    <td><span
                                            class="badge bg-danger-soft text-danger px-2 py-1 rounded-pill">Rejected</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-primary rounded-circle"><i
                                                class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name=Emma+Wilson&background=random&color=fff&rounded=true"
                                                alt="User" class="rounded-circle me-3" width="36" height="36">
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark">Emma Wilson</h6>
                                                <small class="text-muted">emma.w@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Data Science Bootcamp</td>
                                    <td>Oct 21, 2026</td>
                                    <td><span
                                            class="badge bg-success-soft text-success px-2 py-1 rounded-pill">Approved</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-primary rounded-circle"><i
                                                class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div @endsection
