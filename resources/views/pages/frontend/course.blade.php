@extends('components.layouts.home-layout')

@section('title', $course->name . ' | Higher Studies UK')

@section('meta_description', 'Study ' . $course->name . '. Explore course details, entry requirements, duration, fees, and career opportunities.')

@section('meta_keywords',  $course->name . ', online course, higher education, postgraduate degree , ' . $course->category->name)

@section('canonical', url()->current())

@section('og_title', $course->name . ' | Higher Studies UK')

@section('og_description', 'Learn more about ' . $course->name . ' and start your educational journey today.')

@section('content')

        <!-- ========================================== -->
        <!-- 1. HERO SECTION & QUICK INFO BAR -->
        <!-- ========================================== -->
        <section class="course-hero-modern position-relative pt-5 pb-5 overflow-hidden" style="background-color: var(--navy-dark);">
            <!-- Advanced Decorative Background Design -->
            <!-- Soft Radial Glow -->
            <div class="position-absolute top-0 end-0 w-100 h-100" style="background: radial-gradient(circle at 85% 50%, rgba(255,255,255,0.03) 0%, transparent 60%); pointer-events: none;"></div>
            
            <!-- Organic Floating Shapes -->
            <div class="position-absolute d-none d-lg-block floating-element" style="width: 650px; height: 650px; border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; opacity: 0.04; background: linear-gradient(45deg, var(--accent-color), var(--primary-color)); top: -200px; right: -50px; pointer-events: none; transition: all 0.5s ease;"></div>
            
            <div class="position-absolute d-none d-lg-block floating-element" style="width: 450px; height: 450px; border-radius: 60% 40% 30% 70% / 50% 40% 50% 60%; opacity: 0.05; background: var(--secondary-color); bottom: -100px; right: 20%; pointer-events: none; animation-delay: 2.5s; transition: all 0.5s ease;"></div>
            
            <!-- Modern Dot Grid Texture -->
            <div class="position-absolute top-0 end-0 h-100 w-50 d-none d-lg-block" style="background-image: radial-gradient(var(--accent-color) 1.5px, transparent 1.5px); background-size: 35px 35px; opacity: 0.15; mask-image: linear-gradient(to right, transparent, black 80%); -webkit-mask-image: linear-gradient(to right, transparent, black 80%); pointer-events: none;"></div>

            <div class="container position-relative z-1 pt-5 pb-5 text-center text-lg-start">
                <div class="row align-items-center mb-5 pb-5">
                    <div class="col-lg-7">
                        <div class="mb-4 d-inline-flex align-items-center px-4 py-2 text-uppercase fw-bold tracking-wider bg-white bg-opacity-10 shadow-sm" style="border-left: 4px solid var(--accent-color); color: var(--primary-color)">
                            {{ $course->category->name }} Programme
                        </div>
                        <h1 class="display-3 fw-bold font-heading mb-4" style="line-height: 1.15; color: var(--accent-color);">
                            {{ $course->name }}
                        </h1>
                        <h4 class="fw-normal mb-5 opacity-75" style="letter-spacing: 0.5px; border-left: 2px solid var(--accent-color); padding-left: 15px;">
                            {{ $course->short_description }}
                        </h4>
                        <div class="d-flex align-items-center gap-4 justify-content-center justify-content-lg-start mt-4">
                            <a href="#how-to-apply" class="btn cda-btn rounded-0 fw-bold px-4 py-3 hover-lift transition-all" style="background-color: var(--accent-color); color: var(--primary-color);">
                                Apply Scholarship <i class="fa-solid fa-arrow-right-long ms-2"></i>
                            </a>
                            <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#requestInfoModal-{{ $course->id }}" class="text-decoration-none shadow fw-bold px-4 py-3 hover-lift d-flex align-items-center gap-2" style="color: var(--secondary-color); background: rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);">
                                <i class="fa-solid fa-book-open text-gold"></i> Request Information
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Quick Info Modern Grid -->
        <div class="container position-relative z-2" style="margin-top: -80px; margin-bottom: 60px;">
            <div class="row g-3 g-md-4 text-center justify-content-center">
                <!-- Data Item 1 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-money-bills"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Fee</div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">
                            @if ($course->currency === "USD")
                                <i class="fa-solid fa-dollar-sign"></i> {{ $course->program_fee }}
                            @elseif($course->currency === "EUR")
                                <i class="fa-solid fa-euro-sign"></i> {{ $course->program_fee }}                           
                            @else
                                <i class="fa-solid fa-sterling-sign"></i> {{ $course->program_fee }}
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Data Item 2 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-clock fs-5"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Duration <small>(months)</small> </div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">{{ $course->duration }}</div>
                    </div>
                </div>
                <!-- Data Item 3 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-laptop-house fs-5"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Mode</div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">{{ $course->courseMode->name }}</div>
                    </div>
                </div>
                <!-- Data Item 4 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-language fs-5"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Language</div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">{{ $course->language }}</div>
                    </div>
                </div>
                <!-- Data Item 5 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-calendar-check fs-5"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Intake</div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">{{ $course->intake }}</div>
                    </div>
                </div>
                <!-- Data Item 6 -->
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="bg-white p-4 h-100 shadow border-top border-4 hover-lift" style="border-top-color: var(--secondary-color) !important;">
                        <div class="icon-square mx-auto mb-3 d-flex align-items-center justify-content-center text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; background-color: var(--secondary-color);">
                            <i class="fa-solid fa-award fs-5"></i>
                        </div>
                        <div class="small text-muted text-uppercase fw-bold tracking-wider mb-1">Awarded By</div>
                        <div class="fw-bold text-navy fs-5" style="color: var(--navy-dark);">{{ $course->awarded_by }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 2. INTRODUCTION & OBJECTIVES -->
        <!-- ========================================== -->
        <section id="course-overview" class="course-intro-section py-5 bg-light">
            <div class="container py-lg-5 mt-4">
                <div class="row g-4 align-items-stretch">
                    <!-- Left: Introduction -->
                    <div class="{{count($course->programObjective)>0 ? 'col-lg-5' : 'col-12' }}">
                        <div class="bg-color-primary p-4 p-md-5 h-100 rounded-0 d-flex flex-column justify-content-center position-relative overflow-hidden shadow-lg" style="color: white;">
                            <!-- Accent Border -->
                            <div class="position-absolute bottom-0 start-0 w-100" style="height: 6px; background-color: var(--secondary-color);"></div>
                            <!-- Accent Graphic -->
                            <div class="position-absolute end-0 top-0 w-50 h-50 d-none d-md-block" style="background-color: rgba(255,255,255,0.03); clip-path: circle(50% at 100% 0%); pointer-events: none;"></div>

                            <div class="mb-3 d-inline-flex align-items-center text-uppercase fw-bold tracking-wider fs-6" style="color: var(--accent-color);">
                                <i class="fa-solid fa-book-open-reader me-2"></i> Everything You Need To Know
                            </div>
                            <h2 class="display-5 fw-bold font-heading mb-4 text-white">Introduction</h2>
                            <p class="text-white-50 mb-4 text-justify" style="line-height: 1.8;">
                                {!! $course->introduction !!}
                            </p>
                        </div>
                    </div>

                    @if (count($course->programObjective)>0)                        
                        <!-- Right: Objectives Grid -->
                        <div class="col-lg-7">
                            <div class="bg-white p-4 p-md-5 h-100 rounded-0 shadow-sm border border-light position-relative">
                                <h3 class="fw-bold text-navy mb-4 border-bottom pb-3">
                                    <i class="fa-solid fa-bullseye me-2" style="color: var(--secondary-color);"></i> Program Objectives
                                </h3>
                                <div class="row g-3">
                                    <!-- Dynamic Goal Item -->
                                    
                                    @foreach ($course->programObjective as $objective)                                  
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start p-3 bg-light h-100 rounded-0 hover-lift transition-all" style="border-left: 4px solid var(--secondary-color);">
                                                <i class="fa-solid fa-check mt-1 me-3" style="color: var(--secondary-color);"></i> 
                                                <span class="text-muted fw-semibold">{{ $objective->name }}</span>
                                            </div>
                                        </div>
                                    @endforeach


                                    
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 3. ELIGIBILITY & ENTRY REQUIREMENTS -->
        <!-- ========================================== -->
        <section class="eligibility-section py-5 bg-light border-top border-bottom">
            <div class="container py-lg-4">
                <div class="row justify-content-center mb-5 pb-3">
                    <div class="col-lg-8 text-center">
                        <h2 class="display-5 fw-bold text-navy font-heading mb-3">Eligibility &amp; Entry Requirements</h2>
                        <p class="fs-5 text-muted">Clear pathways to begin your academic journey with us.</p>
                    </div>
                </div>

                <div class="row g-4 align-items-stretch">
                    <!-- Standard Entry -->
                    <div class="col-lg-6">
                        <div class="bg-white p-5 rounded-4 shadow-sm h-100 hover-lift d-flex flex-column" style="border-top: 5px solid var(--primary-color);">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-wrap bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; font-size: 1.5rem; color: var(--primary-color);">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <h3 class="fw-bold text-navy mb-0">Standard Entry Route</h3>
                            </div>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-3 mt-2 flex-grow-1">

                                @foreach ($course->entryRequirement as $requirement)                                
                                    <li class="d-flex align-items-start">
                                        <i class="fa-regular fa-circle-check text-gold mt-1 me-3 fs-5"></i>
                                        <span class="text-muted fs-6">{{ $requirement->name }}</span>
                                    </li>
                                @endforeach

                                
                            </ul>
                        </div>
                    </div>

                    <!-- Mature Entry -->
                    <div class="col-lg-6">
                        <div class="bg-white p-5 rounded-4 shadow-sm h-100 hover-lift d-flex flex-column" style="border-top: 5px solid var(--accent-color);">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-wrap bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; font-size: 1.5rem; color: var(--accent-color);">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>
                                <h3 class="fw-bold text-navy mb-0">Mature Entry Route</h3>
                            </div>
                            <p class="small text-uppercase text-muted fw-bold tracking-wider mb-4"><i class="fa-regular fa-clock me-1"></i> Evaluated on a case-by-case basis</p>

                            <ul class="list-unstyled mb-0 d-flex flex-column gap-3 flex-grow-1">

                                @foreach ($course->entryRoute as $route)  
                                    <li class="d-flex align-items-start">
                                        <i class="fa-solid fa-caret-right text-gold mt-1 me-3 fs-5"></i>
                                        <span class="text-muted fs-6">{{ $route->name }}</span>
                                    </li>
                                @endforeach
                                
                            </ul>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- PROGRAM GOALS -->
        <!-- ========================================== -->
        <section class="program-goals-section py-5 bg-color-primary position-relative overflow-hidden border-top border-4" style="border-color: var(--accent-color) !important;">
            <!-- Decorative Background Element -->
            <div class="position-absolute end-0 bottom-0 opacity-10 d-none d-lg-block" style="width: 500px; height: 500px; background: radial-gradient(circle, var(--accent-color) 0%, transparent 70%); pointer-events: none;"></div>
            
            <div class="container py-lg-4 position-relative z-1">
                <div class="row mb-5">
                    <div class="col-lg-8">
                        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background-color: rgba(255,255,255,0.1); color: var(--accent-color);">
                            <i class="fa-solid fa-bullseye"></i> <span class="fw-bold tracking-wider fs-6 text-uppercase">Program Goals</span>
                        </div>
                        <h2 class="display-5 fw-bold text-white font-heading mb-3">Knowledge &amp; Transferable Skills</h2>
                        <p class="fs-5 text-white-50 mb-0">The
                            @if ($course->category->name == 'MBA')
                                M.B.A
                            @else
                                Master's
                            @endif
                            program structure enables delegates to acquire the following capabilities:</p>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Goal Item -->
                    @foreach ($course->programGoal as $goal)
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex align-items-start p-4 h-100 rounded-0 hover-lift transition-all shadow-sm" style="background-color: rgba(255,255,255,0.05); border-top: 4px solid var(--accent-color);">
                                <i class="fa-solid fa-circle-check mt-1 me-3 fs-3" style="color: var(--accent-color);"></i>
                                <span class="text-white fs-6">{{ $goal->name }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- PROGRAM MODULES CURRICULUM -->
        <!-- ========================================== -->
        <section class="program-modules-section py-5 position-relative overflow-hidden" style="background-color: #f8f9fa;">
            <!-- Subtle Background Texture -->
            <div class="position-absolute start-0 top-0 w-100 h-100 opacity-25" style="background-image: radial-gradient(var(--secondary-color) 1px, transparent 1px); background-size: 40px 40px; pointer-events: none; mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent); -webkit-mask-image: linear-gradient(to bottom, transparent, black 10%, black 90%, transparent);"></div>

            <div class="container py-lg-4 position-relative z-1">
                <div class="row mb-5 pb-2">

                    <div class="col-lg-7">
                        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill bg-white shadow-sm border" style="color: var(--navy-dark); border-color: rgba(0,0,0,0.06) !important;">
                            <i class="fa-solid fa-layer-group" style="color:var(--accent-color);"></i> <span class="fw-bold tracking-wider fs-6 text-uppercase">Curriculum</span>
                        </div>
                        <h2 class="display-5 fw-bold text-navy font-heading mb-3">Program Modules</h2>
                        <p class="text-muted fs-5 mb-0">{{ ($course->module->count() - 1) }}  modules plus an  Action Research Paper. Click any row to explore the learning outcomes.</p>
                    </div>
                    
                    <div class="col-lg-5 d-flex align-items-center justify-content-lg-end mt-4 mt-lg-0">
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="px-4 py-3 bg-white rounded-3 shadow-sm text-center">
                                <div class="fw-bold fs-2 text-navy font-heading">{{ ($course->module->count() - 1) }}</div>
                                <div class="text-muted small">Modules</div>
                            </div>
                            <div class="px-4 py-3 bg-white rounded-3 shadow-sm text-center">
                                <div class="fw-bold fs-2 font-heading" style="color:var(--accent-color);">{{ $course->module->sum('ect') }}</div>
                                <div class="text-muted small">ECT</div>
                            </div>
                            <div class="px-4 py-3 bg-white rounded-3 shadow-sm text-center">
                                <div class="fw-bold fs-2 text-navy font-heading">{{ $course->duration }}</div>
                                <div class="text-muted small">Duration (Months) </div>
                            </div>
                        </div>
                    </div>
                </div>
            

                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="accordion module-accordion" id="modulesAccordion">

                            <!-- MBA 501 -->
                            @foreach ($course->module as $module)                       
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed text-black" type="button" data-bs-toggle="collapse" data-bs-target="#mod{{ $module->id }}">
                                            
                                            <span class="flex-grow-1">{{ $module->title }}</span>
                                            <span class="ect-badge bg-color-primary text-white ms-3">{{ $module->ect }} ECT</span>
                                        </button>
                                    </h2>
                                    @if ($module->description)                                       
                                        <div id="mod{{ $module->id }}" class="accordion-collapse collapse" data-bs-parent="#modulesAccordion">
                                            <div class="accordion-body"><i class="fa-solid fa-circle-dot me-2" style="color:var(--accent-color);"></i>{!! $module->description !!}</div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 4. COURSE OVERVIEW -->
        <!-- ========================================== -->
        <section class="course-overview-section py-5 position-relative overflow-hidden" style="background-color: var(--navy-dark);">
            <!-- Background Texture -->
            <div class="position-absolute start-0 top-0 w-100 h-100" style="background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 30px 30px; pointer-events: none;"></div>

            <div class="container py-lg-4 position-relative z-1">
                <!-- Section Header -->
                <div class="row mb-5 pb-2">
                    <div class="col-lg-7">
                        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background-color: rgba(255,255,255,0.08); color: var(--accent-color);">
                            <i class="fa-solid fa-clipboard-list"></i> <span class="fw-bold tracking-wider fs-6 text-uppercase">Course Structure</span>
                        </div>
                        <h2 class="display-5 fw-bold font-heading mb-3">Course Overview</h2>
                        <p class="fs-5 mb-0" style="opacity: 0.75;">A comprehensive breakdown of the program structure, assessment methodology, and grading criteria.</p>
                    </div>
                </div>

                <!-- ===== KEY STATS STRIP (6 cards) ===== -->
                <div class="row g-3 g-lg-4 mb-5">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--accent-color);">
                            <div class="fw-bold display-4 font-heading text-white mb-1">{{ $course->level }}</div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Course Level</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--secondary-color);">
                            <div class="fw-bold display-4 font-heading text-white mb-1">{{ ($course->module->count() - 1) }}</div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Subject Modules</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--accent-color);">
                            <div class="fw-bold display-4 font-heading text-white mb-1">{{ $course->unite_per_module }}</div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Units / Module</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--secondary-color);">
                            <div class="fw-bold display-4 font-heading text-white mb-1">{{ ($course->module->count() - 1) * $course->unite_per_module }}</div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Total Units</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--accent-color);">
                            <div class="fw-bold display-4 font-heading text-white mb-1"> {{ $course->total_ect }}</div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Total ECT</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="text-center p-4 rounded-0 hover-lift transition-all h-100" style="background-color: rgba(0,0,0,0.6); border-left: 4px solid var(--secondary-color);">
                            <div class="fw-bold display-4 fs-1 font-heading text-white mb-1">{{ $course->duration }} </div>
                            <div class="text-uppercase tracking-wider small" style="color: var(--accent-color);">Duration</div>
                        </div>
                    </div>
                </div>

                <!-- ===== DETAIL CARDS ROW ===== -->
                <div class="row g-4 g-lg-5">

                    <!-- Left Column: Study Mode, Assignment, ARP -->
                    <div class="col-lg-6 d-flex flex-column gap-4">

                        <!-- Study Mode Card -->
                        <div class="p-4 rounded-0 d-flex align-items-start gap-3" style="background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-left: 4px solid var(--primary-color);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.08);">
                                <i class="fa-solid fa-laptop-house fs-5" style="color: var(--accent-color);"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Study Mode</h5>
                                @if ($course->courseMode->name === "Self Paced")
                                    <p class="mb-0" style="opacity: 0.75;">Self-Paced Learning System <strong>(Distance Learning)</strong></p>
                                @endif

                                @if ($course->courseMode->name === "Live Session")
                                    <p class="mb-0" style="opacity: 0.75;">Live Session Learning System <strong>( Learning)</strong></p>
                                @endif
                            </div>
                        </div>

                        <!-- Assignment Card -->
                        <div class="p-4 rounded-0 d-flex align-items-start gap-3" style="background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-left: 4px solid var(--accent-color);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.08);">
                                <i class="fa-solid fa-pen-to-square fs-5" style="color: var(--accent-color);"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Assignments</h5>
                                <p class="mb-0" style="opacity: 0.75;">{{ $course->assign_details }}</p>
                            </div>
                        </div>

                        <!-- ARP Card -->
                        <div class="p-4 rounded-0 d-flex align-items-start gap-3 position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--secondary-color), #6b1a33); border: 1px solid rgba(255,255,255,0.1);">
                            <div class="position-absolute end-0 bottom-0" style="width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); pointer-events: none;"></div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 position-relative z-1" style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.15);">
                                <i class="fa-solid fa-graduation-cap fs-5 text-white"></i>
                            </div>
                            <div class="position-relative z-1">
                                <h5 class="fw-bold text-white mb-1">Action Research Paper</h5>
                                <p class="mb-0 text-white" style="opacity: 0.85;">{{ $course->action_research_paper }}</p>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Grading Scale -->
                    <div class="col-lg-6">
                        <div class="p-4 p-lg-5 h-100 rounded-0" style="background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                            <h5 class="fw-bold font-heading mb-4" style="color: var(--accent-color);"><i class="fa-solid fa-chart-column me-2"></i>Assessment &amp; Grading Scale</h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(40,167,69,0.12);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-star text-success"></i> Higher Distinction</span>
                                    <span class="fw-bold text-success">90–100%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(40,167,69,0.08);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-regular fa-star text-success"></i> Distinction</span>
                                    <span class="fw-bold text-success">80–89%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(13,110,253,0.1);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-medal" style="color: #6ea8fe;"></i> First Division</span>
                                    <span class="fw-bold" style="color: #6ea8fe;">70–79%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(13,110,253,0.06);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-award" style="color: #6ea8fe;"></i> Second Division</span>
                                    <span class="fw-bold" style="color: #6ea8fe;">60–69%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(255,193,7,0.1);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-check text-warning"></i> Satisfactory</span>
                                    <span class="fw-bold text-warning">50–59%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-1" style="background-color: rgba(220,53,69,0.1);">
                                    <span class="d-flex align-items-center gap-2"><i class="fa-solid fa-triangle-exclamation text-danger"></i> Fail / Unsatisfactory</span>
                                    <span class="fw-bold text-danger">Below 49%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 4.5 ASSESSMENT INFORMATION -->
        <!-- ========================================== -->
        <section class="assessment-info-section py-5 position-relative overflow-hidden">
            <!-- Background Texture -->
            <div class="position-absolute start-0 top-0 w-100 h-100 opacity-10"></div>
            
            <div class="container py-lg-4 position-relative z-1">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background-color: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.2);">
                            <i class="fa-solid fa-file-signature text-gold"></i>
                            <span class="fw-bold tracking-wider fs-6 text-uppercase text-gold">Evaluation Method</span>
                        </div>
                        <h2 class="display-5 fw-bold font-heading mb-3">Assessment Information</h2>
                        <p class="fs-5" style="opacity: 0.8;">Understand how your learning progress will be evaluated throughout the program.</p>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <!-- Unit Assignments -->
                    <div class="col-lg-6">
                        <div class="p-4 p-md-5 h-100 rounded-0 d-flex flex-column bg-color-primary" style="border: 1px solid rgba(255,255,255,0.08); border-top: 4px solid var(--accent-color);">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-wrap rounded-circle bg-gold-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fa-solid fa-pen-clip text-gold fs-3"></i>
                                </div>
                                <h3 class="fw-bold font-heading text-white mb-0">Unit Assignments</h3>
                            </div>
                            <div class="mb-4">
                                <p class="text-white-50 fs-5 mb-2">{{ $course->assign_details }}</p>
                                <div class="d-flex align-items-center gap-2 py-3 px-4 rounded-3" style="background-color: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05);">
                                    <span class="text-white opacity-50">Total Assignments:</span>
                                    <span class="display-6 fw-bold text-gold font-heading">{{ $course->total_assignment }}</span>
                                    <span class="text-white-50 small mt-2">Assignments</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Research Paper -->
                    <div class="col-lg-6">
                        <div class="p-4 p-md-5 h-100 rounded-0 d-flex flex-column bg-color-secondary" style="border: 1px solid rgba(255,255,255,0.08); border-top: 4px solid var(--primary-color);">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="icon-wrap rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(133, 35, 65, 0.1);">
                                    <i class="fa-solid fa-scroll text-color-secondary fs-3"></i>
                                </div>
                                <h3 class="fw-bold font-heading text-white mb-0">Action Research Paper</h3>
                            </div>
                            <div class="mb-4">
                                <p class="text-white-50 fs-5 mb-3">{{ $course->action_research_paper }}</p>
                                <div class="p-3 rounded-3 d-flex align-items-center justify-content-between" style="background-color: rgba(0, 0, 0, 0.15); border: 1px solid rgba(133, 35, 65, 0.3); backdrop-filter: blur(10px);">
                                    <span class="text-white-50">Requirement:</span>
                                    <span class="badge bg-color-secondary text-white px-3 py-2 text-uppercase tracking-wider">Mandatory</span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="mt-auto pt-4 text-center">
                    <a href="/assesment-details" class="btn-assessment-link d-inline-flex align-items-center gap-2 text-gold text-decoration-none fw-bold hover-lift transition-all">
                        <span>Assesment Details</span>
                        <i class="fa-solid fa-circle-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 5. UNIVERSITY ACCREDITATION -->
        <!-- ========================================== -->
        <section class="accreditation-section py-5 position-relative overflow-hidden" style="background-color: var(--primary-color); border-top: 1px solid rgba(255,255,255,0.1);">
            <!-- Background Elements -->
            <div class="position-absolute start-0 top-0 w-100 h-100 opacity-25" style="background-image: radial-gradient(var(--accent-color) 0.5px, transparent 0.5px); background-size: 30px 30px; pointer-events: none;"></div>
            <div class="position-absolute end-0 top-0 w-50 h-100" style="background: radial-gradient(circle at 70% 30%, rgba(212, 175, 55, 0.08) 0%, transparent 70%); pointer-events: none;"></div>

            <div class="container py-lg-5 position-relative z-1">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center text-white">
                        <h2 class="display-5 fw-bold font-heading mb-3">Accreditation & Recognition</h2>
                        <p class="fs-5" style="opacity: 0.8;">Global Validation of the European International University (EIU-Paris)</p>
                    </div>
                </div>

                <div class="row g-4 align-items-center mb-5 course_accr_items_list">
                    <!-- Featured: ASIC-UK -->
                    @foreach ($course->accreditation as $acc)                        
                        <div class="col-lg-12">
                            <div class="featured-acc-card p-4 rounded-0 position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%); border: 1px solid rgba(255,255,255,0.08); border-left: 5px solid var(--accent-color);">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center mb-4 mb-md-0">
                                        <div class="p-1 bg-white rounded-3 shadow-lg d-inline-block hover-lift transition-all" style="max-width: 150px;">
                                            <img src="{{ asset("storage/" . $acc->logo) }}" alt="ASIC Premier Status" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-md-9 text-white">
                                        <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                                            <h3 class="fw-bold font-heading mb-0 fs-3">{{ $acc->title }}</h3>
                                        </div>
                                        <p class="mb-0" style="opacity: 0.85; line-height: 1.6;">
                                            {{ $acc->description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 6. HOW TO APPLY & REQUIRED DOCUMENTS -->
        <!-- ========================================== -->
        <section id="how-to-apply" class="apply-docs-section cd_app_docs py-5 bg-navy border-top border-bottom">
            <div class="container py-lg-5">
                <div class="row justify-content-center mb-5 pb-3">
                    <div class="col-lg-8 text-center border-bottom pb-4" style="border-color: rgba(255,255,255,0.1) !important;">
                        <h2 class="display-5 fw-bold font-heading mb-3">Admission Process &amp; Documentation</h2>
                        <p class="fs-5">Follow these steps and prepare standard documentation to successfully enroll.</p>
                    </div>
                </div>

                <div class="row g-5">
                    <!-- Left: Process Timeline -->
                    <div class="col-lg-6">
                        <h3 class="font-heading fw-bold text-gold mb-4"><i class="fa-solid fa-list-ol me-2"></i> The steps to apply</h3>
                        <div class="apply-timeline ps-3 ps-md-4 position-relative" style="border-left: 2px dashed rgba(212, 175, 55, 0.3);">
                            
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">1</span>
                                <h5 class="fw-bold mb-1">Submit Documents</h5>
                                <p class="small mb-0">Submit all required documents.</p>
                            </div>
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">2</span>
                                <h5 class="fw-bold mb-1">Initial Review</h5>
                                <p class="small mb-0">Initial review for eligibility.</p>
                            </div>
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">3</span>
                                <h5 class="fw-bold mb-1">Application Form</h5>
                                <p class="small mb-0">If selected then receive the application form.</p>
                            </div>
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">4</span>
                                <h5 class="fw-bold mb-1">Offer &amp; Invoice Issued</h5>
                                <p class="small mb-0">Offer Letter and enrollment Invoice issued to those who are found eligible by WARD.</p>
                            </div>
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">5</span>
                                <h5 class="fw-bold mb-1">Fee Payment &amp; Acceptance</h5>
                                <p class="small mb-0">Make fee payment. Official Acceptance Letter issued by EIU-Paris.</p>
                            </div>
                            <div class="timeline-step position-relative mb-4">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">6</span>
                                <h5 class="fw-bold mb-1">Orientation</h5>
                                <p class="small mb-0">Academic Orientation.</p>
                            </div>
                            <div class="timeline-step position-relative">
                                <span class="step-num bg-color-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center position-absolute" style="width: 35px; height: 35px; left: -54px; top: 0;">7</span>
                                <h5 class="fw-bold mb-1">Portal Access</h5>
                                <p class="small mb-0">Get access to WARD's Learning Management System (Learning Portal).</p>
                            </div>

                        </div>
                    </div>

                    <!-- Right: Required Docs -->
                    <div class="col-lg-6 details_req_docs">
                        <h3 class="font-heading fw-bold text-gold mb-4"><i class="fa-solid fa-folder-open me-2"></i> Required Documents</h3>
                        
                        <div class="accordion required-docs-accordion" id="docsAccordion">
                            <!-- Doc 1 -->
                            <div class="accordion-item bg-transparent border-0 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary fw-bold shadow-none text-white p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc1">
                                        <i class="fa-solid fa-graduation-cap text-gold me-3"></i> Previous Education Certificates
                                    </button>
                                </h2>
                                <div id="doc1" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Previous Education Certificates (Bachelor’s degree/PGD/diploma) &amp; transcripts. (PDF file format). Degree certificate(s) with transcript(s) are required based on your entry route logic (e.g. 1 year to 8 years working experience depending on prior degree level).
                                    </div>
                                </div>
                            </div>
                            <!-- Doc 2 -->
                            <div class="accordion-item bg-transparent border-0 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary text-white fw-bold shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc2">
                                        <i class="fa-solid fa-file-pdf text-gold me-3"></i> Latest CV / Resume
                                    </button>
                                </h2>
                                <div id="doc2" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Latest CV / Resume (PDF file format). Candidates need to submit a latest and complete CV including all the academic, personal and professional information.
                                    </div>
                                </div>
                            </div>
                            <!-- Doc 3 -->
                            <div class="accordion-item bg-transparent border-0 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary text-white fw-bold shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc3">
                                        <i class="fa-solid fa-image text-gold me-3"></i> Passport Sized Photo
                                    </button>
                                </h2>
                                <div id="doc3" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Passport Sized Photo (JPG or PNG file format). A passport sized/clear photo is needed for the application form.
                                    </div>
                                </div>
                            </div>
                            <!-- Doc 4 -->
                            <div class="accordion-item bg-transparent border-0 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary text-white fw-bold shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc4">
                                        <i class="fa-solid fa-envelope-open-text text-gold me-3"></i> Reference Letter(s)
                                    </button>
                                </h2>
                                <div id="doc4" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Reference Letter(s). (PDF file format). At least two reference letters from current or previous workplace or university professor to check professional authenticity or study background.
                                    </div>
                                </div>
                            </div>
                            <!-- Doc 5 -->
                            <div class="accordion-item bg-transparent border-0 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary text-white fw-bold shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc5">
                                        <i class="fa-solid fa-id-card text-gold me-3"></i> Identification Card
                                    </button>
                                </h2>
                                <div id="doc5" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Passport copy or National ID card (JPG or PNG format).
                                    </div>
                                </div>
                            </div>
                            <!-- Doc 6 -->
                            <div class="accordion-item bg-transparent border-0" style="border-color: rgba(255,255,255,0.1) !important;">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-color-primary text-white fw-bold shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#doc6">
                                        <i class="fa-solid fa-pen-nib text-gold me-3"></i> Personal Statement
                                    </button>
                                </h2>
                                <div id="doc6" class="accordion-collapse collapse" data-bs-parent="#docsAccordion">
                                    <div class="accordion-body px-0 pt-2 pb-0 small">
                                        Personal Statement (Minimum 500 words). Addressing: what do you believe you will benefit from the program at this stage of your career? How would you like to see your career develop over the next 5 years? What are your career objectives?
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Application Tips Box -->
                        <div class="bg-gold-light p-4 rounded-4 mt-4" style="background-color: rgba(212, 175, 55, 0.1);">
                            <h5 class="text-gold fw-bold mb-3"><i class="fa-solid fa-lightbulb me-2"></i> Application Tips</h5>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                                <li><i class="fa-solid fa-circle-dot opacity-50 me-2" style="font-size: 8px;"></i> Submit your application early to secure your preferred start date.</li>
                                <li><i class="fa-solid fa-circle-dot opacity-50 me-2" style="font-size: 8px;"></i> Ensure all documents are clear, complete, and properly formatted.</li>
                                <li><i class="fa-solid fa-circle-dot opacity-50 me-2" style="font-size: 8px;"></i> Contact our admissions team if you have any questions.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Section: Free Assessment CTA -->
                <div class="free-assessment-cta position-relative overflow-hidden mt-5">
                    <div class="container position-relative z-1">
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                                <div class="assessment-inner d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
                                    <div class="assessment-content text-center text-lg-start">
                                        <h3 class="fw-bold font-heading text-white mb-2">
                                            <i class="fa-solid fa-file-circle-check text-gold me-2"></i> Free Assessment
                                        </h3>
                                        <p class="text-white opacity-75 mb-0 fs-5">
                                            Submit your documents to <a href="mailto:info@higherstudies.uk" class="text-gold fw-bold text-decoration-underline">info@higherstudies.uk</a> and get a <strong class="text-gold">FREE</strong> Assessment!
                                        </p>
                                    </div>
                                    <a href="mailto:info@higherstudies.uk" class="btn btn-academic-primary flex-shrink-0">
                                        Submit Now <i class="fa-solid fa-paper-plane ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- ========================================== -->
        <!-- 7. HOW YOU WILL LEARN -->
        <!-- ========================================== -->
        <section class="learning-methods-section py-5 bg-light position-relative overflow-hidden">
            <div class="container-fluid px-lg-4 px-xl-5 py-lg-4 position-relative z-1">

                <div class="row justify-content-center mb-5 pb-3">
                    <div class="col-lg-8 text-center border-bottom pb-4" style="border-color: rgba(255,255,255,0.1) !important;">
                        <h2 class="display-5 fw-bold font-heading mb-3">How you will learn</h2>
                        <p class="fs-5">Our flexible learning model combines the structure of traditional education with the freedom of online learning. Access course materials, submit assignments, and connect with peers and instructors—all at your own pace.</p>
                    </div>
                </div>

                <!-- RESPONSIVE SPREAD FLOW -->
                <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-6 justify-content-center">
                    
                    <!-- 1 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Video<br>Lectures</h3>
                            <p class="flow-card-desc">Dive into the dynamic video lessons that bring complex concepts to life, anytime and anywhere!</p>
                            <!-- Arrow overlapping to the right -->
                            <div class="flow-chevron">
                                <svg viewBox="0 0 24 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 2L20 20L4 38" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 2 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Text<br>Materials</h3>
                            <p class="flow-card-desc">Master your course with crisp, downloadable PDFs. Your ultimate on-the-go study champion.</p>
                            <div class="flow-chevron">
                                <svg viewBox="0 0 24 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 2L20 20L4 38" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 3 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Reference<br>Books</h3>
                            <p class="flow-card-desc">Unlock deeper knowledge with free textbooks designed to fuel your curiosity and expertise.</p>
                            <div class="flow-chevron">
                                <svg viewBox="0 0 24 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 2L20 20L4 38" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 4 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Instructor<br>Support</h3>
                            <p class="flow-card-desc">Get realtime answers and mentorship from experts - just a click away, 24/7.</p>
                            <div class="flow-chevron">
                                <svg viewBox="0 0 24 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 2L20 20L4 38" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 5 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Student<br>Forum</h3>
                            <p class="flow-card-desc">Join a thriving community to swap ideas, solve challenges and grow with peers worldwide.</p>
                            <div class="flow-chevron">
                                <svg viewBox="0 0 24 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 2L20 20L4 38" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- 6 -->
                    <div class="col flow-col position-relative">
                        <div class="flow-card">
                            <h3 class="flow-card-title">Live Chat<br>For Tech<br>Support</h3>
                            <p class="flow-card-desc">Fix hiccups in seconds with instant live chat with the technical team and keeping your learning journey seamless.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- 8. FREQUENTLY ASKED QUESTIONS -->
        <!-- ========================================== -->
        <section class="faq-section py-5 position-relative">
            <div class="container py-lg-5">
                <div class="row mb-5 justify-content-center text-center">
                    <div class="col-lg-8">
                        <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-question text-navy"></i>
                            <span class="fw-semibold text-uppercase tracking-wider">Got Questions?</span>
                        </div>
                        <h2 class="display-5 fw-bold text-navy font-heading mb-3">Frequently Asked Questions</h2>
                        <p class="fs-5 text-muted">Everything you need to know about our programme, enrollment, and what to expect.</p>
                    </div>
                </div>

                @if($course->category->name == 'MBA')
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="accordion premium-faq-accordion" id="mbaFaqAccordion">
                                
                                <!-- FAQ 1 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                            What is the self-paced MBA programme, and how does it work?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our self-paced MBA programme is designed to provide participants with the flexibility to complete their degree at their own pace, anytime and anywhere. Participants will have access to our online learning platform, where they can complete coursework & interact with instructors. With no fixed lecture schedule, participants can manage their time effectively to balance work, personal, and academic commitments.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 2 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                            What are the benefits of a self-paced MBA programme?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our self-paced program offers numerous benefits, including flexibility, convenience, and personalized learning. Participants can accelerate or decelerate their pace according to their needs, allowing them to manage their time effectively and achieve their academic goals.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 3 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                            How long does it take to complete the self-paced MBA programme?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            The duration of the program is 01 (One) year. Depending on individual circumstances participant can take additional 06 (Six) Months to complete the program.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 4 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                            Are there any prerequisites for admission to the self-paced MBA programme?
                                        </button>
                                    </h2>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes, applicants must hold a bachelor's degree from an accredited institution and meet the program's specific admission requirements, which may include reference letters, a personal statement, personal identification.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 5 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                            How will I be assessed in this programme?
                                        </button>
                                    </h2>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            The assessment is based on assignments and research paper only. There will be no exams.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                            How do I interact with instructors in a self-paced programme?
                                        </button>
                                    </h2>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our online learning platform provides various tools for participants to interact with instructors, including discussion about the subject matter and usually the reply is given within 24-48hrs.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                            Is the self-paced MBA programme globally recognized?
                                        </button>
                                    </h2>
                                    <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            The MBA programme is validated (audited, quality controlled and quality assured) by our academic partner universities.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                            Do I have any advantage if I apply for a 2nd MBA?
                                        </button>
                                    </h2>
                                    <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes, There will be a special discount available when applied for a second MBA program. Along with the special fee, you only need to complete the 3 specialized subjects and submit Research paper to complete the MBA programme.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                            What kind of technical support is available for the online platform?
                                        </button>
                                    </h2>
                                    <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our technical support team is available 24/7 to assist with any technical issues or concerns. Participants can contact us via email, phone, or live chat for prompt support.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                            Are there any scholarships available for the self-paced MBA programme?
                                        </button>
                                    </h2>
                                    <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes, we are offering partial scholarships to help make our programme more affordable. Please visit our website or contact our representative to know more.We hope this FAQ helps! If you have any further questions, please don't hesitate to reach out to our admissions team.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif

                @if($course->category->name == "Master's")
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="accordion premium-faq-accordion" id="mbaFaqAccordion">
                                
                                <!-- FAQ 1 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                            What is the self-paced Master's programme, and how does it work?
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our self-paced Master&#39;s programme offers maximum flexibility, allowing you to complete your degree according to your own schedule, from anywhere in the world. You will have full access to our comprehensive online learning platform, which houses all course materials, lectures, and resources. Without fixed lecture times, you can seamlessly integrate your studies with professional and personal commitments.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 2 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                            What are the benefits of a self-paced Master's programme?
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            The key benefits are unparalleled flexibility, personalized learning pace, and the ability to balance your education with work, family, or other obligations. You can accelerate through familiar topics or take more time to engage deeply with complex subjects, making your learning journey truly your own.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 3 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                            How long does it take to complete the self-paced Master's programme?
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            The standard duration for the MSSDIR program is 01 (One) year. Understanding the demands on working professionals, we allow an additional 06 (Six) months grace period to complete all requirements, including the final Action Research Paper.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 4 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                            Are there any prerequisites for admission to the self-paced Master's programme?
                                        </button>
                                    </h2>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes, applicants must hold a recognized bachelor&#39;s degree in any discipline. The admission process also requires a statement of purpose, a current CV, letters of recommendation, and personal identification documents to assess your suitability for graduate-level study in this field.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 5 -->
                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                            How will I be assessed in this programme?
                                        </button>
                                    </h2>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Assessment is continuous and designed for practical application. You will be evaluated through structured module assignments (e.g., policy briefs, critical essays, research proposals) and the culminating 18-ECT Action Research Paper. There are no traditional proctored exams.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                            How do I interact with instructors in a self-paced programme?
                                        </button>
                                    </h2>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            You will have direct access to instructors and academic mentors through our dedicated online platform. You can engage in subject-specific discussion forums, schedule virtual consultations, and receive detailed feedback on your assignments. Instructors typically respond to queries within 24-48 hours.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                            Is the self-paced Master's programme globally recognized?
                                        </button>
                                    </h2>
                                    <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes. The academic quality, rigor, and standards of the MSSDIR programme are validated (audited, quality controlled, and assured) by our network of accredited academic partner universities, ensuring its recognition and credibility.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                            Do I have any advantage if I apply for a 2nd Masters?
                                        </button>
                                    </h2>
                                    <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Absolutely. We value continued learning and offer a special alumni discount to graduates of our programs who wish to pursue a second master's degree with us.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                            What kind of technical support is available for the online platform?
                                        </button>
                                    </h2>
                                    <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Our dedicated technical support team is available 24/7 to assist you with any platform-related issues. You can reach them via email, live chat, or a dedicated support hotline for prompt resolution.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item shadow-sm mb-4 rounded-4 overflow-hidden position-relative pb-0 border-0" style="background-color: #fff;">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold text-navy shadow-none collapsed fs-5 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                            Are there any scholarships available for the self-paced Master's programme?
                                        </button>
                                    </h2>
                                    <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#mbaFaqAccordion">
                                        <div class="accordion-body text-muted border-top border-light">
                                            Yes, we offer a limited number of partial scholarships based on merit and demonstrated financial need. We encourage you to visit our website's scholarships page or contact our admissions team for detailed information and application procedures.

                                            We hope this FAQ helps! If you have any further questions, please don't hesitate to reach out to our admissions team.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </section>

        <!-- ========================================== -->
        <!-- 9. STUDENT REVIEWS & FEEDBACK -->
        <!-- ========================================== -->
        <section class="reviews-section py-5 bg-light position-relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="position-absolute end-0 top-0 opacity-25" style="width: 300px; height: 300px; background: radial-gradient(circle, var(--accent-color) 0%, transparent 70%); filter: blur(60px); pointer-events: none;"></div>
            <div class="position-absolute start-0 bottom-0 opacity-25" style="width: 300px; height: 300px; background: radial-gradient(circle, var(--navy-dark) 0%, transparent 70%); filter: blur(60px); pointer-events: none;"></div>

            <div class="container py-lg-5 position-relative z-1">
                <div class="row mb-5 justify-content-center text-center">
                    <div class="col-lg-8">
                        <div class="badge-premium-modern mb-3 d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-star text-gold"></i>
                            <span class="fw-semibold text-uppercase tracking-wider text-navy">Success Stories</span>
                        </div>
                        <h2 class="display-5 fw-bold text-navy font-heading mb-3">Student Reviews &amp; Feedback</h2>
                        <p class="fs-5 text-muted mb-4">Hear directly from our global alumni about their transformative journey with our MBA programme.</p>
                        
                        <!-- Trustpilot Rating Snippet -->
                        <div class="d-inline-flex flex-column flex-sm-row align-items-center justify-content-center gap-3 bg-white p-3 px-lg-4 rounded-4 shadow-sm border border-secondary border-opacity-10 position-relative z-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-navy fs-5">Excellent</span>
                                <div class="stars text-gold d-flex gap-1">
                                    <i class="fa-solid fa-star bg-success text-white p-1 rounded-1" style="font-size: 0.8rem;"></i>
                                    <i class="fa-solid fa-star bg-success text-white p-1 rounded-1" style="font-size: 0.8rem;"></i>
                                    <i class="fa-solid fa-star bg-success text-white p-1 rounded-1" style="font-size: 0.8rem;"></i>
                                    <i class="fa-solid fa-star bg-success text-white p-1 rounded-1" style="font-size: 0.8rem;"></i>
                                    <i class="fa-solid fa-star-half-stroke bg-success text-white p-1 rounded-1" style="font-size: 0.8rem;"></i>
                                </div>
                            </div>
                            <div class="vr d-none d-sm-block bg-secondary opacity-25"></div>
                            <div class="text-muted small">
                                <strong class="text-dark">4.5</strong> out of 5 <a href="https://www.trustpilot.com/review/worldacademy.uk" class="text-navy fw-bold text-decoration-none">Reveiws</a>
                            </div>
                            <div class="d-flex align-items-center gap-1 ms-sm-2">
                                <i class="fa-solid fa-star text-success fs-4"></i>
                                <span class="fw-bolder text-dark fs-5" style="font-family: Arial, sans-serif; letter-spacing: -0.5px;">Trustpilot</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Swiper -->
                        <div class="swiper reviewsSwiper px-2 py-4">
                            <div class="swiper-wrapper">
                                
                                <!-- Review 1 -->
                                <div class="swiper-slide h-auto">
                                    <div class="review-card bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100 d-flex flex-column position-relative border" style="border-color: rgba(39, 81, 96, 0.05) !important;">
                                        <div class="quote-icon position-absolute top-0 end-0 mt-4 me-4 opacity-10">
                                            <i class="fa-solid fa-quote-right" style="font-size: 4rem; color: var(--navy-dark);"></i>
                                        </div>
                                        <div class="stars mb-3 text-gold fs-6">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                        <p class="review-text flex-grow-1 fs-5 fst-italic text-secondary mb-4" style="line-height: 1.7;">
                                            "I attained my MBA in project management with WARD. Great experience, the guidance of the instructors, the well structured course material and the professional delivery of the course was all amazing. Thank you 🙏"
                                        </p>
                                        <div class="reviewer-info d-flex align-items-center border-top pt-4" style="border-color: rgba(0,0,0,0.05) !important;">
                                            <div class="avatar rounded-circle bg-navy d-flex align-items-center justify-content-center text-white fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                                BT
                                            </div>
                                            <div>
                                                <h5 class="fw-bold text-navy mb-0">Boikobo Tshetlhane</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Review 2 -->
                                <div class="swiper-slide h-auto">
                                    <div class="review-card bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100 d-flex flex-column position-relative border" style="border-color: rgba(39, 81, 96, 0.05) !important;">
                                        <div class="quote-icon position-absolute top-0 end-0 mt-4 me-4 opacity-10">
                                            <i class="fa-solid fa-quote-right" style="font-size: 4rem; color: var(--navy-dark);"></i>
                                        </div>
                                        <div class="stars mb-3 text-gold fs-6">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                        <p class="review-text flex-grow-1 fs-5 fst-italic text-secondary mb-4" style="line-height: 1.7;">
                                            "The whole organization and setup is superb. The lecture slides are wonderful and top notch. World Academy of Research is a wonderful place. I have done 1 diploma, 1 post graduate diploma and two MBAs. So, o know what I’m saying. I hereby recommend to anyone requiring expert education."
                                        </p>
                                        <div class="reviewer-info d-flex align-items-center border-top pt-4" style="border-color: rgba(0,0,0,0.05) !important;">
                                            <div class="avatar rounded-circle bg-gold d-flex align-items-center justify-content-center text-white fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                                RA
                                            </div>
                                            <div>
                                                <h5 class="fw-bold text-navy mb-0">Rotimi Adeyemi</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Review 3 -->
                                <div class="swiper-slide h-auto">
                                    <div class="review-card bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100 d-flex flex-column position-relative border" style="border-color: rgba(39, 81, 96, 0.05) !important;">
                                        <div class="quote-icon position-absolute top-0 end-0 mt-4 me-4 opacity-10">
                                            <i class="fa-solid fa-quote-right" style="font-size: 4rem; color: var(--navy-dark);"></i>
                                        </div>
                                        <div class="stars mb-3 text-gold fs-6">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                        <p class="review-text flex-grow-1 fs-5 fst-italic text-secondary mb-4" style="line-height: 1.7;">
                                            "I am humbled and grateful to have attained Mba in Leadership and Strategic Management through Ward, It was a cheap, convenient and flexible method of study. The team were prompt in addressing situations. I highly recommend Ward for anyone who is trying to further their studies."
                                        </p>
                                        <div class="reviewer-info d-flex align-items-center border-top pt-4" style="border-color: rgba(0,0,0,0.05) !important;">
                                            <div class="avatar rounded-circle bg-color-secondary d-flex align-items-center justify-content-center text-white fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                                KT
                                            </div>
                                            <div>
                                                <h5 class="fw-bold text-navy mb-0">kgotla tuna kgetseyamore</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Review 4 -->
                                <div class="swiper-slide h-auto">
                                    <div class="review-card bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100 d-flex flex-column position-relative border" style="border-color: rgba(39, 81, 96, 0.05) !important;">
                                        <div class="quote-icon position-absolute top-0 end-0 mt-4 me-4 opacity-10">
                                            <i class="fa-solid fa-quote-right" style="font-size: 4rem; color: var(--navy-dark);"></i>
                                        </div>
                                        <div class="stars mb-3 text-gold fs-6">
                                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                        </div>
                                        <p class="review-text flex-grow-1 fs-5 fst-italic text-secondary mb-4" style="line-height: 1.7;">
                                            "I attained my MBA in Project Management with World Academy and it was the best experience ever. The program is well organized. I loved my time with the institution."
                                        </p>
                                        <div class="reviewer-info d-flex align-items-center border-top pt-4" style="border-color: rgba(0,0,0,0.05) !important;">
                                            <div class="avatar rounded-circle bg-navy d-flex align-items-center justify-content-center text-white fw-bold fs-5 me-3" style="width: 50px; height: 50px;">
                                                TM
                                            </div>
                                            <div>
                                                <h5 class="fw-bold text-navy mb-0">Tsaone Montsho</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Swiper Pagination -->
                            <div class="swiper-pagination position-relative mt-4"></div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3 mt-4 mt-lg-5 position-relative z-1">
                            <a href="https://www.trustpilot.com/review/worldacademy.uk" class="btn btn-navy px-5 py-3 rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <span>View All Reviews</span> <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="https://www.trustpilot.com/evaluate/worldacademy.uk" class="btn btn-outline-navy px-5 py-3 rounded-pill fw-bold d-flex align-items-center justify-content-center gap-2 bg-white">
                                <span>Write a Review</span> <i class="fa-solid fa-pen"></i>
                            </a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        {{--  modals --}}
        <x-utilities.request-info-modal :course_name="$course->name" :course_id="$course->id" />

    @push("js")
        <script>
            // document.querySelector
        </script>
    @endpush
@endsection