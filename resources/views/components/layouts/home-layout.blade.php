<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', "Online MBA, Masters & DBA Programs | Higher Studies UK")</title>

    <meta name="description" content="@yield('meta-description', "Advance your career with affordable, self-paced online MBA, Master's, and DBA degrees. Apply for partial scholarships today!")">

    <meta name="keywords" content="@yield('meta-keywords', 'online mba uk, distance learning masters degree, online dba programs, executive education online, self paced online degrees, affordable distance learning mba, european international university paris degrees, online master of science, business administration doctorate online, professional certificate courses uk')">

    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:title" content="@yield('og_title', 'Advance your career with affordable, self-paced online MBA, Master’s, and DBA degrees. Apply for partial scholarships today!')">

    <meta property="og:url" content="{{ url()->current() }}">

    <meta property="og:description" content="@yield('og_description', 'Explore higher education opportunities with Higher Studies UK.')">

    
    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- font awesome cdn -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- google font -->

    <!-- swiper.js cdn -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>

    @stack('metastyle')
    
    <!-- css -->
    <link rel="stylesheet" href={{ asset("/frontend/css/style.css") }}>

    

    @stack('css')
</head>
<body>
    
    @if (session('success'))
        <x-utilities.success-toast :message="session('success')" />
    @endif

    @if (session('failed'))
        <x-utilities.success-toast :message="session('failed')" />
    @endif
    
    <x-frontend.header />

    {{-- {{ dd($officeaddresses) }} --}}

    <main>

        @yield('content')

        <x-frontend.footer :officeaddresses="$officeaddresses" />

    </main>



    <!-- Modal -->
    <div class="modal fade" id="hsApplyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content hs-modal">

        <!-- Header -->
        <div class="modal-header hs-modal-header">
            <h5 class="modal-title">Start Your Application</h5>
            <button type="button" class="btn-close hs-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- Body -->
        <div class="modal-body hs-modal-body">

            <form>

            <div class="hs-grid">

                <div class="hs-field">
                <label>Full Name</label>
                <input type="text" placeholder="Your full name">
                </div>

                <div class="hs-field">
                <label>Email Address</label>
                <input type="email" placeholder="you@email.com">
                </div>

                <div class="hs-field">
                <label>Contact</label>
                <input type="text" placeholder="+8801xxxxxxx">
                </div>

                <div class="hs-field">
                <label>Country</label>
                <input type="text" placeholder="Your country">
                </div>

                <div class="hs-field hs-full">
                <label>Select Program</label>
                <select>
                    <option>Select program</option>
                    <option>MBA</option>
                    <option>Masters</option>
                    <option>DBA</option>
                </select>
                </div>

            </div>

            <button type="submit" class="hs-submit-btn">
                Submit
            </button>

            </form>

        </div>

        </div>

    </div>
    </div>

    <!-- Scroll to top -->
    <button id="scrollTop" aria-label="Back to top"><i class="fa-solid fa-chevron-up"></i></button>

    {{-- live chat plugin --}}
    {{-- <script src="https://cdn.pulse.is/livechat/loader.js" data-live-chat-id="66b5fff55938c9f06403c01e" async></script> --}}


    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- fontawesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js" integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- bootstrap cdn -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- gsap cdn -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/ScrollTrigger.min.js"></script>

    <!-- particles cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tsparticles/3.9.1/tsparticles.bundle.min.js" integrity="sha512-LGuO2AmmzgQ9Y2878Olrq8Om4F1EZLJRL6s3Y1XyJLCqRMe1435MnoVybPMnFC+ZwY9CSSj1rLlRcEVYG+MvVw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script src="https://asset-tidycal.b-cdn.net//js/embed.js"></script>

    <!-- js -->
    <script src={{ asset("/frontend/js/main.js") }}></script>

    @stack('js')
</body>
</html>