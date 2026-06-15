@props(["course", "popular_course" => false])


<div class="course-card bg-white rounded-4 p-0 shadow-sm h-100 d-flex flex-column transition-all position-relative overflow-hidden border-0 swiper-slide">
    <!-- Decorative Header Background -->
    <div class="course-card-bg position-absolute w-100 top-0 start-0" style="height: 100px; z-index: 0; background-color: var(--primary-color);">
        <div class="position-absolute end-0 top-0 dcb"></div>
    </div>

    <div class="p-4 p-lg-5 d-flex flex-column h-100 position-relative z-1 pt-4">
        <!-- Badge & Social floating on the bg -->
        <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="badge text-navy rounded-pill px-3 py-2 font-xs fw-bold shadow-sm"
                    style="background-color: var(--accent-color);">{{ $course->category->name }}</span>
                <div class="social-share d-flex gap-2">
                <a href="https://wa.me/message/E6TQQNCIJ3N7J1" class="text-white hover-text-gold transition-all"><i class="fa-brands fa-whatsapp fs-5"></i></a>
                <a href="#" class="text-white hover-text-gold transition-all"><i class="fa-regular fa-envelope fs-5"></i></a>
            </div>
        </div>

        <a href="/course/{{ $course->id }}/{{ $course->slug }}" style="text-decoration: none;">
            <h4 class="course-card-title fw-bold text-navy font-heading mb-2 mt-3" style="font-size: 1.4rem; line-height: 1.4;">{{ $course->name }}</h4>
        </a>

        <p
            class="text-secondary-custom font-xs fw-semibold mb-2 pb-2 border-bottom border-light text-uppercase tracking-wider text-center"> {{ $course->short_description }}</p>

        <div class="course-details d-flex flex-column gap-2 mb-3 flex-grow-1">
            <div class="c-detail-item d-flex justify-content-between align-items-center bg-white border border-light rounded-3 p-3 shadow-sm transition-all hover-border-gold">
                <span class="text-muted font-sm d-flex align-items-center gap-2">
                    <div class="icon-circle-sm bg-primary-light text-navy"><i class="fa-solid fa-tag"></i></div> Course
                    Fee
                </span>
                <span class="fw-bold text-navy font-sm">
                            @if ($course->currency === "GBP")
                                <i class="fa-solid fa-sterling-sign"></i> {{ $course->program_fee }}
                            @elseif($course->currency === "EUR")
                                <i class="fa-solid fa-euro-sign"></i> {{ $course->program_fee }}                           
                            @else
                                <i class="fa-solid fa-dollar-sign"></i> {{ $course->program_fee }}
                            @endif
                </span>
            </div>
            <div class="c-detail-item d-flex justify-content-between align-items-center bg-white border border-light rounded-3 p-3 shadow-sm transition-all hover-border-gold">
                <span class="text-muted font-sm d-flex align-items-center gap-2">
                    <div class="icon-circle-sm bg-primary-light text-navy"><i class="fa-solid fa-laptop-code"></i></div>
                    Learning Mode
                </span>
                <span class="fw-semibold text-dark font-sm">{{ $course->courseMode->name }} Learning</span>
            </div>
            <div
                class="c-detail-item d-flex justify-content-between align-items-center bg-white border border-light rounded-3 p-3 shadow-sm transition-all hover-border-gold">
                <span class="text-muted font-sm d-flex align-items-center gap-2">
                    <div class="icon-circle-sm bg-primary-light text-navy"><i class="fa-regular fa-clock"></i></div>
                    Duration
                </span>
                <span class="fw-semibold text-dark font-sm">{{ $course->duration }} Months</span>
            </div>
        </div>

        @if (!$popular_course)            
            <div class="course-actions d-flex flex-wrap flex-column gap-2 mt-auto pt-0">
                <div class="d-flex gap-2">
                    <a href="/course/{{ $course->id }}/{{ $course->slug }}" class="btn btn-outline-modern flex-grow-1 font-sm py-2 px-1 justify-content-center border-1 fw-semibold text-nowrap">Details</a>
                    <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#curriculumModal" class="btn btn-outline-modern flex-grow-1 font-sm py-2 px-1 justify-content-center border-1 fw-semibold text-nowrap">Curriculum</a>
                </div>
                <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#requestInfoModal-{{ $course->id }}" class="btn btn-primary-modern flex-grow-1 font-sm py-2 justify-content-center fw-semibold w-100 shadow-sm hover-lift">Request Info <i class="fa-solid fa-arrow-right ms-2 font-xs"></i></a>
            </div>
        @endif
    </div>
</div>

<x-utilities.request-info-modal :course_name="$course->name" :course_id="$course->id" />
<x-utilities.course-curricullumn-modal :modules="$course->module" :category="$course->category->name" />
