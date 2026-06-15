@props(["category", "modules"])

<div class="modal fade" id="curriculumModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content custom-modal">

      <!-- Header -->
      <div class="modal-header border-0">
        <h5 class="modal-title fw-semibold">Program Curriculum</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body pt-0">

        <div class="accordion custom-accordion" id="curriculumAccordion">

          <!-- Item 1 -->
            @foreach ($modules as $module) 
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#course{{ $module->id }}">
                            <span class="course-title">{{ $module->title }}</span>
                        </button>
                    </h2>
                    @if ($module->description)                        
                        <div id="course{{ $module->id }}" class="accordion-collapse collapse show" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                {!! $module->description !!}
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach


        </div>

      </div>

    </div>
  </div>
</div>