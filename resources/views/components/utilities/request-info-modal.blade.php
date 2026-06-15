@props(["course_name", "course_id"])

<!-- Modal -->
<div class="modal fade" id="requestInfoModal-{{ $course_id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content custom-modal">

      <!-- Header -->
      <div class="modal-header border-0">
        <h5 class="modal-title fw-semibold">Request Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body pt-0">
        <x-forms.form method="POST" action="/request-info-application/{{ $course_id }}">

            <div class="row g-3">

              

                <!-- Name -->
                <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control custom-input" placeholder="Enter your name">
                </div>

                <input value="{{ $course_name }}" name="course_name" hidden>
                <input name="user_time" id="user_time" hidden>
                <input name="user_timezone" id="user_timezone" hidden>


                <!-- Email -->
                <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control custom-input" placeholder="Enter your email">
                </div>

                <!-- Contact -->
                <div class="col-md-6">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_no" class="form-control custom-input" placeholder="+880...">
                </div>

                <!-- Country -->
                <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control custom-input" placeholder="Your country">
                </div>

                <!-- Designation -->
                <div class="col-md-6">
                <label class="form-label">Designation <span class="optional">(Optional)</span></label>
                <input type="text" name="designation" class="form-control custom-input" placeholder="Your role">
                </div>

                <!-- Organization -->
                <div class="col-md-6">
                <label class="form-label">Organization <span class="optional">(Optional)</span></label>
                <input type="text" name="organization" class="form-control custom-input" placeholder="Company / Institute">
                </div>

            </div>
            <button type="submit" class="btn btn-primary custom-btn px-4 mt-4">Submit</button>
        </x-forms.form>
      </div>

      <!-- Footer -->
      <div class="modal-footer border-0 pt-0">
        <button class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

@if ($errors->any())
  <script>
    document.addEventListener('DOMContentLoaded', ()=>{
      let myModal = new bootstrap.Modal(document.querySelector('#requestInfoModal'.-{{ $course_id }}))
      myModal.show()
    })
  </script>
@endif

@push("js")
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const now = new Date();
      const time = now.toISOString();
      const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

      // set for ALL user_time inputs
      document.querySelectorAll('[name="user_time"]').forEach(input => {
          input.value = time;
      });

      // set for ALL user_timezone inputs
      document.querySelectorAll('[name="user_timezone"]').forEach(input => {
          input.value = timezone;
      });
    });
  </script>
@endpush