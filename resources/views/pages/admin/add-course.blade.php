@extends('components.layouts.admin-layout')

@section('content')

<!-- Main Content Area -->
<div class="container-fluid px-4 py-2 main-dashboard-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Add New Course</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/admin/all-courses" class="text-decoration-none">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add New</li>
                </ol>
            </nav>
        </div>
        <a href="/admin/all-courses" class="btn btn-outline-secondary d-flex align-items-center px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12 col-xl-10 mx-auto">
            <x-forms.form method="POST" action="/admin/add-course" enctype="multipart/form-data">
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5">
                        <h5 class="fw-bold text-dark mb-0">Basic Details</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Course / Program Full Title <span class="text-danger">*</span> </label>
                            <input type="text" value="{{ old("name") }}" class="form-control bg-light" name="name" placeholder="e.g. Master of Business Administration in Tourism Design" required>
                        </div>

                        <div class="row g-4 mb-4">

                            <!-- course level -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Course Level</label>
                                <select name="level" class="form-select bg-light" required>
                                    <option selected disabled value="">Choose Level...</option>
                                    <option value="7">Level-7</option>
                                    <option value="6">Level-6</option>
                                    <option value="5">Level-5</option>
                                    <option value="4">Level-4</option>
                                </select>
                            </div>

                            <!-- duration -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Duration (Months)</label>
                                <input type="text" name="duration" value="{{ old("duration") }}" class="form-control bg-light" placeholder="e.g. 12 - 18" required>
                            </div>

                            <!-- intake -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Intake (Months) </label>
                                <input type="text" name="intake" value="{{ old("intake") }}" class="form-control bg-light" placeholder="e.g. 6" required>
                            </div>

                            <!-- Awarded -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Awarded By </label>
                                <input name="awarded_by" value="{{ old("awarded_by") }}" type="text" class="form-control bg-light" placeholder="e.g. University of Technology Sydney" required>
                            </div>

                            <!-- Language -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Language </label>
                                <input type="text" name="language" value="{{ old("language") }}" class="form-control bg-light" placeholder="e.g. English" required>
                            </div>

                            <!-- Category -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Course Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select bg-light" required>
                                    <option selected disabled value="">Select Category...</option>
                                    @foreach ($categories as $category)                                      
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Mode -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Course Mode <span class="text-danger">*</span></label>
                                <select name="course_mode_id" class="form-select bg-light" required>
                                    <option selected disabled value="">Select Mode...</option>
                                    @foreach ($courseModes as $mode)
                                       <option value="{{ $mode->id }}">{{ $mode->name }}</option> 
                                    @endforeach
                                </select>
                            </div>

                            <!-- Total Assignments -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Total Assignments </label>
                                <input name="total_assignment" type="text" value="{{ old("total_assignment") }}" class="form-control bg-light" placeholder="e.g. 20" required>
                            </div>

                            <!-- Unites Per Module -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Unites Per Module </label>
                                <input name="unite_per_module" type="text" value="{{ old("unite_per_module") }}" class="form-control bg-light" placeholder="e.g. 4">
                            </div>

                            <!-- Credits -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Credits </label>
                                <input name="credits" type="number" value="{{ old("credits") }}" class="form-control bg-light" placeholder="e.g. 4">
                            </div>

                            <!-- Student Capacity -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Capacity </label>
                                <input name="capacity" type="number" value="{{ old("capacity") }}" class="form-control bg-light" placeholder="e.g. 4">
                            </div>

                            <!-- Student Capacity -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">ARP ECT </label>
                                <input name="arp_ect" type="number" value="{{ old("arp_ect") }}" class="form-control bg-light" placeholder="e.g. 18">
                            </div>

                        </div>

                        <div class="row g-4 mb-4">

                            <!-- total units -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Total Units</label>
                                <div class="input-group">
                                    <input name="total_unit" value="{{ old("total_unit") }}" type="number" class="form-control bg-light" placeholder="72" required>
                                    <span class="input-group-text bg-white text-muted">Units</span>
                                </div>
                            </div>

                            <!-- total ects -->
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Total ECTS</label>
                                <div class="input-group">
                                    <input name="total_ect" type="number" value="{{ old("total_ect") }}" class="form-control bg-light" placeholder="90" required>
                                    <span class="input-group-text bg-white text-muted">ECTS</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label fw-medium text-muted small">University</label>
                                <select name="university_id" class="form-select bg-light" required>
                                    <option selected disabled value="">Select University <span class="text-danger">*</span></option>
                                    @foreach ($universities as $university)
                                        <option value="{{ $university->id }}"> {{ $university->name }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- short descripton -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Short Description</label>
                            <textarea name="short_description" class="form-control bg-light" rows="5" placeholder="Enter full course description overview..."></textarea>
                        </div>

                        <!-- course introduction -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Introduction</label>
                            <textarea id="add_course_intro" class="form-control bg-light" rows="5" name="introduction" placeholder="Enter full course description overview..."></textarea>
                        </div>

                        <!-- course introduction -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Action Research Paper</label>
                            <input type="text" class="form-control bg-light" name="action_research_paper" value="{{ old("action_research_paper") }}" placeholder="Enter full course description overview...">
                        </div>

                        <!-- Assignment Details -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted small">Assignment Details</label>
                            <input type="text" class="form-control bg-light" name="assign_details" name="assign_details" placeholder="Each Unit contains 01 (One) Final Assignment">
                        </div>

                    </div>
                </div>

                <!-- modules curriculum -->
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Modules Curriculum</h5>
                        <button type="button" id="addModuleBtn" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i> Add Module</button>
                    </div>

                    <div class="card-body p-4 p-md-5" id="modulesContainer">
                        <p class="text-muted small mb-4">You can define the specific modules and core subjects belonging to this course below.</p>

                        <div class="module-item bg-light p-4 rounded border mb-4 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-2 me-2 remove-module-btn"><i class="bi bi-trash fs-5"></i></button>
                            <div class="row g-3">
                                <div class="col-md-9">
                                    <label class="form-label fw-medium text-muted small">Module Title</label>
                                    <input type="text" name="modules[0][title]" class="form-control bg-white shadow-sm border-0" placeholder="e.g. Strategic Management">
                                </div>
                                <div class="col-12 d-flex flex-wrap">
                                    <div class="col-md-3">
                                        <label class="form-label fw-medium text-muted small">Order</label>
                                        <input type="number" name="modules[0][order]" class="form-control bg-white shadow-sm border-0" placeholder="e.g. 1" value="1">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-medium text-muted small">ECT</label>
                                        <input type="number" name="modules[0][ect]" class="form-control bg-white shadow-sm border-0" placeholder="e.g. 1">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium text-muted small">Module Description</label>
                                    <textarea name="modules[0][description]" id="add_module_description" class="form-control bg-white shadow-sm border-0" rows="3" placeholder="Brief overview of module contents..."></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Standard Entry Route -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Entry Requirements</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary add-dynamic-btn" data-container="standardEntryContainer" data-placeholder="e.g. A Bachelor’s degree from a recognized institution..."><i class="bi bi-plus"></i> Add Requirement</button>
                    </div>
                    <div class="card-body p-4 p-md-5" id="standardEntryContainer">
                        <div class="dynamic-item bg-light p-3 rounded border mb-2 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-1 me-1 remove-dynamic-btn"><i class="bi bi-trash"></i></button>
                            <input type="text" name="entry_req[]" class="form-control bg-white shadow-sm border-0" placeholder="e.g. A Bachelor’s degree from a recognized institution...">
                        </div>
                    </div>
                </div>

                <!-- Mature Entry Route -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Mature Entry Route</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary add-dynamic-btn" data-container="matureEntryContainer" data-placeholder="e.g. High school diploma with 5+ years of relevant experience..."><i class="bi bi-plus"></i> Add Route</button>
                    </div>
                    <div class="card-body p-4 p-md-5" id="matureEntryContainer">
                        <div class="dynamic-item bg-light p-3 rounded border mb-2 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-1 me-1 remove-dynamic-btn"><i class="bi bi-trash"></i></button>
                            <input type="text" name="entry_routes[]" class="form-control bg-white shadow-sm border-0" placeholder="e.g. High school diploma with 5+ years of relevant experience...">
                        </div>
                    </div>
                </div>

                <!-- Program Goals -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Program Goals</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary add-dynamic-btn"
                            data-container="programGoalsContainer" data-placeholder="e.g. Develop strategic leadership skills..."><i class="bi bi-plus"></i> Add Goal</button>
                    </div>
                    <div class="card-body p-4 p-md-5" id="programGoalsContainer">
                        <div class="dynamic-item bg-light p-3 rounded border mb-2 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-1 me-1 remove-dynamic-btn"><i class="bi bi-trash"></i></button>
                            <input type="text" class="form-control bg-white shadow-sm border-0" name="program_goals[]" placeholder="e.g. Develop strategic leadership skills...">
                        </div>
                    </div>
                </div>

                <!-- Course Objectives -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Course Objectives</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary add-dynamic-btn"
                            data-container="courseObjectivesContainer"
                            data-placeholder="e.g. Master the principles of global tourism management..."><i
                                class="bi bi-plus"></i> Add Objective</button>
                    </div>
                    <div class="card-body p-4 p-md-5" id="courseObjectivesContainer">
                        <div class="dynamic-item bg-light p-3 rounded border mb-2 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-1 me-1 remove-dynamic-btn"><i class="bi bi-trash"></i></button>
                            <input type="text" class="form-control bg-white shadow-sm border-0" name="program_objectives[]" placeholder="e.g. Master the principles of global tourism management...">
                        </div>
                    </div>
                </div>

                <!-- Course Objectives -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Program Outcomes</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary add-dynamic-btn"
                            data-container="courseOutcomeContainer" data-placeholder="e.g. Master the principles of global tourism management..."><i class="bi bi-plus"></i> Add Outcome</button>
                    </div>
                    <div class="card-body p-4 p-md-5" id="courseOutcomeContainer">
                        <div class="dynamic-item bg-light p-3 rounded border mb-2 position-relative">
                            <button type="button" class="btn btn-sm btn-link text-danger position-absolute top-0 end-0 mt-1 me-1 remove-dynamic-btn"><i class="bi bi-trash"></i></button>
                            <input type="text" class="form-control bg-white shadow-sm border-0" name="program_outcomes[]" placeholder="e.g. Master the principles of global tourism management...">
                        </div>
                    </div>
                </div>

                <!-- Accreditation -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Accreditation</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column gap-3">
                            @foreach ($accreditations as $accr)                                
                                <div class="form-check">
                                    <input name="accreditations[]" class="form-check-input" value="{{ $accr->id }}" type="checkbox">
                                    <label class="form-check-label" for="checkChecked">
                                        {{ $accr->title }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- image -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Cover Image (Optional)</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">

                        <div class="row">
                            <!-- Fee -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Image </label>
                                <label for="logoinput" class="border w-100 border-2 border-dashed rounded p-4 text-center bg-light">
                                    <i class="bi bi-cloud-arrow-up text-primary fs-2 mb-2"></i>
                                    <p class="small text-dark fw-medium mb-1">Upload Image</p>
                                    <p class="small text-muted mb-0" style="font-size: 0.75rem;">PNG, JPG, SVG up to 2MB</p>
                                    <input id="logoinput" name="image" type="file" accept="image/*" hidden="">
                                </label>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Payment -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Payment</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">

                        <div class="row">
                            <!-- Fee -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Course Fee <span class="text-danger">*</span> </label>
                                <input type="number" value="{{ old("program_fee") }}" name="program_fee" class="form-control bg-light" placeholder="e.g. 200">
                            </div>
    
                            <!-- Special Fee -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Special Fee </label>
                                <input name="special_fee" value="{{ old("special_fee") }}" type="number" class="form-control bg-light" placeholder="e.g. 120">
                            </div>

                            <!-- Currency -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-medium text-muted small">Currency</label>
                                <select name="currency" class="form-select bg-light" required>
                                    <option selected disabled value="">Select Currency</option>
                                    <option value="GBP">GBP</option>
                                    <option value="EUR">EUR</option>
                                    <option value="USD">USD</option>
                                </select>
                            </div>

                            <!-- Scholarship -->
                            <div class="col-md-4">
                                <label class="form-label fw-medium text-muted small">Scholarship</label>
                                <select name="scholarship" class="form-select bg-light" required>
                                    <option selected disabled value="">Select Availablity</option>
                                    <option value="available">Available</option>
                                    <option value="unavailable">Unavailable</option>
                                </select>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Schedule -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4 px-md-5 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">Schedule</h5>
                    </div>
                    <div class="card-body p-4 p-md-5">

                        <div class="row">
                            <!-- Fee -->
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-medium text-muted small">Course Start Date </label>
                                <input name="start_date" value="{{ old("start_date") }}" type="date" class="form-control bg-light" placeholder="e.g. 200">
                            </div>
    
                            <!-- Special Fee -->
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-medium text-muted small">Course End Date </label>
                                <input name="end_date" value="{{ old("end_date") }}" type="date" class="form-control bg-light" placeholder="e.g. 200">
                            </div>

                            <!-- Currency -->
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-medium text-muted small">Time Zone</label>
                                <select name="timezone" class="form-select bg-light">
                                    <option selected disabled value="">Select UTC</option>
                                    <option value="UTC+6">BD, Dhaka</option>
                                    <option value="UTC-4">USA, New York</option>
                                    <option value="UTC+0">UK, London</option>
                                </select>
                            </div>

                            <!-- Special Fee -->
                            <div class="col-12">
                                <label class="form-label fw-medium text-muted small">Enroll Close </label>
                                <input name="enroll_close" type="date" class="form-control bg-light" placeholder="e.g. 200">
                            </div>

                        </div>

                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mb-5">
                    <button value="draft" name="status" type="submit" class="btn btn-light px-4 bg-white shadow-sm border">Save as Draft</button>
                    <button value="publish" name="status" type="submit" class="btn btn-primary px-5 shadow-sm">Publish Course</button>
                </div>

            </x-forms.form>
        </div>
    </div>

</div>

@push("jslinks")
    <!-- jodit editor -->
    <script src="https://cdn.jsdelivr.net/npm/jodit@latest/es2021/jodit.fat.min.js"></script>
@endpush

@push("js")
    <script>
        const editor1 = Jodit.make('#add_course_intro', {height: 300});

        Jodit.make('#add_module_description', {
            statusbar: false,
            buttons: ['bold', 'italic', 'source'],
        });
    </script>
@endpush

@endsection
