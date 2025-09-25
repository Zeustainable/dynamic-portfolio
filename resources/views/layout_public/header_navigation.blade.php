<!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

<link rel="stylesheet" href="/assets/css/Header_footer/Header_stylesheet.css" />
<link rel="stylesheet" href="/assets/css/Mobile_responsive/Header_footer/Header_stylesheet.css" />

<!-- ====================================================================================================== -->

<section class="section-header">
    <nav class="navbar navbar-expand-lg {{ $custom_page->background_color }} position-fixed top-0 w-100" data-bs-theme="dark">
        <div class="container">

            <!-- LOGO | HOME -->
            <a data-aos="fade-down" data-aos-duration="1000" class="fs-2 {{ $custom_page->text_color }} text-decoration-none fw-bold" href="/">{{ $custom_page->header_text }}</a>

            <!-- MOBILE TOGGLE -->
            <button data-aos="fade-down" data-aos-duration="1400" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- NAVIGATION LINKS + BUTTONS | DESKTOP VIEW -->
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

                <!-- HOME NAVIGATION -->
                <div class="d-flex flex-grow-1 justify-content-center">
                    <div class="navbar-nav gap-3">
                        <a data-aos="fade-down" data-aos-duration="1200" class="nav-link fs-6 {{ $custom_page->text_color }} {{ $active == 'home' ? 'active' : '' }}" href="/">Home</a>
                        <a data-aos="fade-down" data-aos-duration="1400" class="nav-link fs-6 {{ $custom_page->text_color }} {{ $active == 'about' ? 'active' : '' }}" href="/about">About</a>
                        <a data-aos="fade-down" data-aos-duration="1600" class="nav-link fs-6 {{ $custom_page->text_color }} {{ $active == 'project' ? 'active' : '' }}" href="/project">Project</a>
                        <a data-aos="fade-down" data-aos-duration="1800" class="nav-link fs-6 {{ $custom_page->text_color }} {{ $active == 'contact' ? 'active' : '' }}" href="/contact">Contact</a>
                    </div>
                </div>

                <!-- FUNCTIONAL NAVIGATION -->
                <div class="div-button d-flex justify-content-end">
                    <a data-aos="fade-down" data-aos-duration="2000" class="btn btn-outline-{{ str_replace('text-', '', $custom_page->text_color) }} {{ $custom_page->text_color }} text-decoration-none rounded p-1 px-4 m-1" href="/calculator">Calculator</a>
                    <a data-aos="fade-down" data-aos-duration="2200" class="btn btn-{{ str_replace('text-', '', $custom_page->text_color) }} text-decoration-none text-{{ str_replace('bg-', '', $custom_page->background_color) }} rounded p-1 px-4 m-1" href="/crud">C.R.U.D</a>
                </div>
            </div>
        </div>
    </nav>
</section>

<!-- ====================================================================================================== -->