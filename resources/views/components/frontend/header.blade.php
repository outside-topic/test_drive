@push('css')
<style>
    #suggestBox a {
        border: none;
        padding: 10px 14px;
        font-size: 14px;
    }

    #suggestBox a:hover {
        background: #f1f5f9;
    }
</style>
@endpush

<header class="premium-navbar navbar navbar-expand-lg p-0 py-2">
    <div class="container-fluid flex-lg-column px-0">
        <!-- Top Section: Logos, Search, and Auth -->
        <div class="navbar-top w-100 d-flex justify-content-between align-items-center px-3 px-lg-4 border-bottom-lg pb-lg-2">
            <div class="logos-container d-flex align-items-center gap-2 gap-lg-3">
                <a href="https://www.worldacademy.uk">
                    <img src="{{ asset('/frontend/images/wa-logo-vertical.png') }}" alt="WARD Logo" class="logo-main">
                </a>
                <a href="/">
                    <img src="{{ asset('/frontend/images/MBA-Final-Logo.png') }}"alt="MBA Logo" class="logo-affiliate">
                </a>
            </div>

            <div class="d-flex w-100 d-search-cont">
                <div class="search-bar-container mx-auto">
                    <form action="/courses/search" method="GET" class="position-relative">
                        <input type="text" name="q" placeholder="Search for courses, degrees..." class="unique-search">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <div id="suggestBox" class="list-group position-absolute w-100 shadow-sm mt-2" style="z-index: 999; display: none; max-height: 250px; overflow-y: auto; border-radius: 10px;">
                        </div>
                    </form>
                    <!-- Suggestion Box -->
                </div>
            </div>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarBottom" aria-controls="navbarBottom" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Desktop Search and Auth -->
            <div class="d-none d-lg-flex align-items-center gap-4">
                <div class="auth-links m-0 d-flex gap-3">
                    <a href="#" class="btn-premium btn-login">Login</a>
                    <a href="#" class="btn-premium btn-register">Register</a>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Navigation Links -->
        <nav class="navbar-bottom collapse navbar-collapse w-100 justify-content-center mt-2 mt-lg-2" id="navbarBottom">
            <ul class="nav-links navbar-nav gap-lg-4 pb-3 pb-lg-0 px-3 px-lg-0 w-100 justify-content-center">
                <li class="nav-item"><a href="/" class="nav-link px-0">Home</a></li>
                <li class="nav-item"><a href="/about" class="nav-link px-0">About</a></li>

                <li class="nav-item dropdown has-dropdown">
                    <a href="#" class="nav-link px-0 dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">Programs</a>
                    <ul class="dropdown-menu border-0 shadow-sm mt-0">
                        <li><a href="/mba" class="dropdown-item">MBA</a></li>
                        <li><a href="/masters" class="dropdown-item">Masters</a></li>
                        <li><a href="/doctorate" class="dropdown-item">Doctorate</a></li>
                        <li><a href="/application-form" class="dropdown-item">Application Form</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown has-dropdown">
                    <a href="#" class="nav-link px-0 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Affiliation</a>
                    <ul class="dropdown-menu border-0 shadow-sm mt-0">
                        <li><a href="/eiu-paris" class="dropdown-item">EIU - Paris</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a href="/contact" class="nav-link px-0">Contact</a></li>

                <li class="nav-item dropdown has-dropdown">
                    <a href="#" class="nav-link px-0 dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">Verify</a>
                    <ul class="dropdown-menu border-0 shadow-sm mt-0">
                        <li><a href="verify.html" class="dropdown-item">Certification Verification</a></li>
                        <li><a href="#" class="dropdown-item">Verify LearnerID</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a href="/partner-with-us" class="nav-link px-0">Become Partner</a></li>

                <li class="nav-item has-mega position-static">
                    <a href="#" class="nav-link px-0 dropdown-toggle">
                        Student
                    </a>

                    <div class="mega-menu">
                        <div class="container py-4">
                            <div class="row g-4 justify-content-center">

                                <!-- Column 1 -->
                                <div class="col-lg-4">
                                    <h6 class="mega-title">Prospective Students</h6>
                                    <a href="/prospective-student-admission-and-reactivation" class="mega-link">Admission Application & Reactivation</a>
                                    <a href="/prospective-student-tuition-and-fees" class="mega-link">Tuition & Fees</a>
                                    <a href="#"  class="hs-btn-trigger mega-link" data-bs-toggle="modal" data-bs-target="#hsApplyModal">Download Brochure</a>
                                </div>

                                <!-- Column 2 -->
                                <div class="col-lg-4">
                                    <h6 class="mega-title">Existing Students</h6>
                                    <a href="/existing-student-grades-and-transcript" class="mega-link">Grades & Transcripts</a>
                                    <a href="/existing-student-services" class="mega-link">Student Services</a>
                                    <a href="/existing-student-sap-standards" class="mega-link">Satisfactory Academic Progress-Standards</a>
                                </div>

                                

                            </div>
                        </div>
                    </div>
                </li>
                
            </ul>

            <!-- Mobile Search & Auth-->
            <div class="d-lg-none px-3 pb-3 d-flex flex-column gap-3 mt-3 border-top pt-3">
                <div class="search-bar-container m-0 w-100">
                    <form action="/search" method="GET" class="position-relative">
                        <input type="text" name="q" placeholder="Search for courses..." class="unique-search w-100">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    </form>
                </div>
                <div class="auth-links m-0 w-100 d-flex justify-content-between">
                    <a href="#" class="btn-premium btn-login px-2">Login</a>
                    <a href="#"
                        class="btn-premium btn-register px-2 flex-grow-1 justify-content-center d-flex align-items-center text-center ms-2">Register</a>
                </div>
            </div>
        </nav>
    </div>
</header>


@push('js')
    <script>



        
        function showBox() {
            document.getElementById('suggestBox').style.display = 'block';
        }

        const searchInputBox = document.querySelector('.unique-search');
        searchInputBox.addEventListener('focus', showBox);

        searchInputBox.addEventListener('input', async (e) => {
            let query = e.target.value;
            let box = document.querySelector("#suggestBox");

            if (query.length < 2) {
                box.innerHTML = "";
                box.style.display = "none";
                return;
            }

            try {
                const response = await fetch(`/courses/suggest?q=${query}`);
                const data = await response.json();

                box.innerHTML = "";

                if (data.length > 0) {
                    data.forEach(course => {
                        let htmlElm = `
                            <a href="/course/${course.id}/${course.slug}"
                            class="list-group-item list-group-item-action">
                                ${course.name}
                            </a>
                        `;

                        box.insertAdjacentHTML('beforeend', htmlElm);
                    });

                    box.style.display = "block";
                } else {
                    box.innerHTML = `<div class="list-group-item text-muted">No results</div>`;
                    box.style.display = "block";
                }

            } catch (err) {
                console.log(err);
            }
        });

        function filterCourses(value) {
            let items = document.querySelectorAll('#suggestBox a');
            let box = document.getElementById('suggestBox');

            let hasMatch = false;

            items.forEach(item => {
                if (item.textContent.toLowerCase().includes(value.toLowerCase())) {
                    item.style.display = 'block';
                    hasMatch = true;
                } else {
                    item.style.display = 'none';
                }
            });

            box.style.display = hasMatch ? 'block' : 'none';
        }

        // hide when click outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.position-relative')) {
                document.getElementById('suggestBox').style.display = 'none';
            }
        });

        
        </script>
@endpush
<script></script>