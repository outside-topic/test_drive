<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <div class="logo-box">
            <i class="bi bi-shield-fill-check text-primary fs-3 me-2"></i>
            <h4 class="mb-0 fw-bold">AdminPanel</h4>
        </div>
    </div>

    <div class="sidebar-user text-center">
        <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff&rounded=true" alt="Admin"
            class="rounded-circle profile-img mb-2">
        <h6 class="text-white mb-0 fw-semibold">Admin User</h6>
        <p class="text-muted small mb-0">Super Admin</p>
    </div>

    <ul class="list-unstyled components mt-4">
        <li class="sidebar-label">Main Menu</li>

        <li class="{{ request()->is('admin') ? 'active' : "" }}">
            <a href="/admin">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>

        <li class="{{ (request()->is('admin/all-users') || request()->is('admin/add-admin')) ? 'active' : '' }}">
            <a href="#adminSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-person-badge-fill"></i> Admin Users
            </a>
            <ul class="collapse list-unstyled" id="adminSubmenu">
                <li><a href="/admin/all-users"><i class="bi bi-dash"></i> All Admins</a></li>
                <li><a href="/admin/add-admin"><i class="bi bi-dash"></i> Add New Admin</a></li>
            </ul>
        </li>

        <li class="{{ (request()->is('admin/all-courses') || request()->is('admin/add-course') || request()->is('admin/all-category') || request()->is('admin/course-mode') ) ? 'active' : '' }}">
            <a href="#coursesSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-journal-text"></i> Courses & Modules
            </a>
            <ul class="collapse list-unstyled" id="coursesSubmenu">
                <li><a href="/admin/all-courses"><i class="bi bi-dash"></i> All Courses</a></li>
                <li><a href="/admin/add-course"><i class="bi bi-dash"></i> Add New Course</a></li>
                <li><a href="/admin/all-category"><i class="bi bi-dash"></i> Course Categories</a></li>
                <li><a href="/admin/course-mode"><i class="bi bi-dash"></i> Course Modes</a></li>
            </ul>
        </li>

        <li class="sidebar-label mt-4">Mail Boxes</li>

        <li class="{{ (request()->is('admin/request-info-list') || request()->is('admin/request-info-details')) ? 'active' : '' }}">
            <a href="/admin/request-info-list">
                <i class="bi bi-envelope-paper-fill"></i> Request Info Box
            </a>
        </li>

        <li class="{{ (request()->is('admin/application-form-apply-list') || request()->is('admin/application-form-apply-details')) ? 'active' : '' }}">
            <a href="/admin/application-form-apply-list">
                <i class="bi bi-envelope-check-fill"></i> Application Box
            </a>
        </li>

        <li class="{{ (request()->is('admin/registry-form-data-list') || request()->is('admin/application-details')) ? 'active' : '' }}">
            <a href="/admin/registry-form-data-list">
                <i class="bi bi-file-person-fill"></i> Registration Form Box
            </a>
        </li>

        <li class="{{ (request()->is('admin/contact-list') || request()->is('admin/contact-list')) ? 'active' : '' }}">
            <a href="/admin/contact-list">
                <i class="bi bi-telephone-outbound-fill"></i> Contact Form Box
            </a>
        </li>

        <li class="{{ (request()->is('admin/partner-application-list') || request()->is('admin/partner-application-list')) ? 'active' : '' }}">
            <a href="/admin/partner-application-list">
                <i class="bi bi-person"></i> Partner Application
            </a>
        </li>

        <li class="sidebar-label mt-4">University Profiles</li>

        <li class="{{ request()->is('admin/university') ? 'active' : '' }}">
            <a href="/admin/university">
                <i class="bi bi-building"></i> Universities
            </a>
        </li>

        <li class="{{ (request()->is('admin/accreditation-list') || request()->is('admin/add-accreditation')) ? 'active' : '' }}">
            <a href="#accreditationSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-award-fill"></i> Accreditations
            </a>
            <ul class="collapse list-unstyled" id="accreditationSubmenu">
                <li><a href="/admin/accreditation-list"><i class="bi bi-dash"></i> All Accreditations</a></li>
                <li><a href="/admin/add-accreditation"><i class="bi bi-dash"></i> Add New</a></li>
            </ul>
        </li>

        {{-- ================================
        == Others
        ================================ --}}

        <li class="sidebar-label mt-4">Others</li>

        <li class="{{ request()->is('admin/address-list') ? 'active' : '' }}">
            <a href="/admin/address-list">
                <i class="bi bi-file-person-fill"></i> Office Address
            </a>
        </li>

        <li class="{{ request()->is('admin/brochure') ? 'active' : '' }}">
            <a href="/admin/brochure">
                <i class="bi bi-book-fill"></i> Brochures
            </a>
        </li>


        {{-- ================================
        == Settings and tools
        ================================ --}}

        <li class="sidebar-label mt-4">Settings & Tools</li>
        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i> General Settings
            </a>
        </li>
        <li>
            <a href="#">
                <i class="bi bi-shield-lock-fill"></i> Security
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <x-forms.form method="POST" action="/admin/logout">
            <button type="submit" href="#" class="btn btn-logout w-100 text-start">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </x-forms.form>
    </div>
</nav>
