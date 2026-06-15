@extends('components.layouts.home-layout')

@section('content')

<section class="hs-apply-banner">
    <div class="container text-center">
        <h1 class="hs-apply-title">
            Start Your Journey – Apply for MBA / Master’s Programs
        </h1>
        <p class="hs-apply-subtitle">
            Submit your application to take the next step in your career
        </p>
    </div>
</section>


<section class="hs-apply-section">
    <div class="container">

        <div class="hs-apply-card">

            <h3 class="hs-apply-form-title">Programme Application Form</h3>
            <p class="hs-apply-form-subtitle">Fill out the form below to start your journey towards academic excellence</p>

            <x-forms.form class="row g-4 hs-apply-form" action="/application-form-apply/store" method="POST">

                <input name="user_time" id="user_time" hidden>
                <input name="user_timezone" id="user_timezone" hidden>

                <!-- Program -->
                <div class="col-12">
                    <label class="hs-apply-label">Program of Interest</label>
                    <select name="program" class="form-control hs-apply-input">
                        <option selected disabled>Select Program</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Personal -->
                <div class="col-12 hs-apply-section-title">Personal Information</div>

                <div class="col-md-6">
                    <label class="hs-apply-label">Full Name</label>
                    <input type="text" name="name" class="form-control hs-apply-input" placeholder="Your full name">
                </div>

                <div class="col-md-6">
                    <label class="hs-apply-label">Email Address</label>
                    <input type="email" name="email" class="form-control hs-apply-input" placeholder="Your email">
                </div>

                <div class="col-md-6">
                    <label class="hs-apply-label">Country</label>
                    <input type="text" name="country" class="form-control hs-apply-input" placeholder="Your country">
                </div>

                <div class="col-md-6">
                    <label class="hs-apply-label">WhatsApp Number</label>
                    <input type="text" name="whatsapp" class="form-control hs-apply-input" placeholder="0...">
                </div>

                <!-- Professional -->
                <div class="col-12 hs-apply-section-title">Professional Background</div>

                <div class="col-md-4">
                    <label class="hs-apply-label">Work Experience</label>
                    <input type="text" name="work_experience" class="form-control hs-apply-input" placeholder="e.g. 2 years">
                </div>

                <div class="col-md-4">
                    <label class="hs-apply-label">
                        Designation <span class="hs-apply-optional">(Optional)</span>
                    </label>
                    <input type="text" name="designation" class="form-control hs-apply-input" placeholder="Your role">
                </div>

                <div class="col-md-4">
                    <label class="hs-apply-label">
                        Organization <span class="hs-apply-optional">(Optional)</span>
                    </label>
                    <input type="text" name="organization" class="form-control hs-apply-input" placeholder="Company name">
                </div>

                <!-- Education -->
                <div class="col-12 hs-apply-section-title">Educational Background</div>

                <div class="col-12">
                    <div class="hs-apply-checkbox-group">

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="Master's Degree">
                            <span>Master's Degree</span>
                        </label>

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="Bachelor's Degree">
                            <span>Bachelor's Degree</span>
                        </label>

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="Post Graduate Diploma">
                            <span>Post Graduate Diploma</span>
                        </label>

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="Diploma">
                            <span>Diploma</span>
                        </label>

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="HND">
                            <span>HND (Higher National Diploma)</span>
                        </label>

                        <label class="hs-apply-checkbox">
                            <input type="checkbox" name="education[]" value="Advance Diploma">
                            <span>Advance Diploma</span>
                        </label>

                    </div>
                </div>

                <!-- Submit -->
                <div class="col-12 text-center mt-3">
                    <button type="submit" class="hs-apply-btn px-5 py-3">
                        Submit Application
                    </button>
                </div>

            </x-forms.form>

        </div>

    </div>
</section>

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

@endsection