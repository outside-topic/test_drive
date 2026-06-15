<!-- Topbar -->
<nav class="navbar navbar-expand-lg topbar mb-4">
    <div class="container-fluid">

        <button type="button" id="sidebarCollapse" class="btn btn-toggle d-lg-none">
            <i class="bi bi-list"></i>
        </button>

        <form class="d-none d-md-flex search-form ms-3 p-relative">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control multi-search-form-input" placeholder="Search by email or phone...">
            </div>
            <div class="multi_search_suggest bg-white p-3 position-absolute shadow">
                
            </div>
        </form>

        <div class="ms-auto d-flex align-items-center topbar-actions">

            <!-- Notifications Dropdown -->
            <div class="dropdown me-3">
                <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    <span
                        class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle notification-badge">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow notification-dropdown border-0">
                    <li>
                        <h6 class="dropdown-header fw-bold">Notifications</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-start py-2" href="#">
                            <div class="icon-circle bg-primary-soft text-primary me-3">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">New User Registered</p>
                                <small class="text-muted">5 minutes ago</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-start py-2" href="#">
                            <div class="icon-circle bg-success-soft text-success me-3">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Payment Received</p>
                                <small class="text-muted">1 hour ago</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-center text-primary fw-medium small" href="#">View all
                            notifications</a></li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff&rounded=true"
                        alt="Admin" width="32" height="32" class="rounded-circle me-2">
                    <span class="d-none d-md-inline fw-medium text-dark">Admin User</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 profile-dropdown">
                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person me-2"></i> My Profile</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear me-2"></i> Account Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <x-forms.form method="POST" action="/admin/logout">
                            <button type="submit" class="dropdown-item py-2 text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </x-forms.form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
