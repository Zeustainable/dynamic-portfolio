@extends('layout_public.front')

@section('main')
    <!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

    <link rel="stylesheet" href="/assets/css/Home/Home_stylesheet.css" />
    <link rel="stylesheet" href="/assets/css/Mobile_responsive/Home/Home_stylesheet.css" />

    <!-- ====================================================================================================== -->

    <!-- HEADING | SECTION -->
    <section class="d-none public-header position-relative d-flex justify-content-center align-items-center bg-dark">
        <img src="/assets/img/public/wallpaper/home-wallpaper.png" class="img-fluid w-100 opacity-50" alt="Responsive image">
        <div class="position-absolute">
            <span class="fs-1 text-light text-uppercase custom-text-shadow">Rod Dominic Satsatin</span>
        </div>
    </section>

    <!-- HERO | SECTION -->
    <section class="container">
        <div class="container-fluid row d-flex justify-content-evenly align-items-center">
            <div class="col-md-7 mt-custom">
                <span class="text-{{ str_replace('bg-', '', $custom_page->background_color) }} text-uppercase letter-space"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="1400">
                    Portfolio
                </span>
                @foreach($home_hero as $item)
                <h1 class="text-{{ str_replace('bg-', '', $custom_page->background_color) }} text-uppercase fw-bold"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="1600">
                    {{ $item->applicant_name }}
                </h1>
                <h2 class="text-{{ str_replace('bg-', '', $custom_page->background_color) }} text-uppercase"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="1800">
                    {{ $item->applicant_position }}
                </h2>
                <p  class="text-{{ str_replace('bg-', '', $custom_page->background_color) }}"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="2000">
                    {{ $item->content_data }}
                </p>
                @endforeach
                <button class="text-uppercase letter-space fw-bold p-2 px-3 btn-custom btn btn-{{ str_replace('bg-', '', $custom_page->background_color) }}"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="2200">
                    <a href="#GetStarted" class="text-decoration-none text-white">Get Started</a>
                </button>
                <button class="text-uppercase letter-space fw-bold p-2 px-3 btn-custom border border-2 border-{{ str_replace('bg-', '', $custom_page->background_color) }} btn btn-white"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="2400">
                    <a href="/contact" class="text-decoration-none text-{{ str_replace('bg-', '', $custom_page->background_color) }}">Contact</a>
                </button>
            </div>
            <div class="col-md-5">
                <img src="/assets/img/public/content/home/home-me-image.png" class="img-custom" alt="Me"
                    data-aos="fade-zoom-in"
                    data-aos-easing="ease-in-back"
                    data-aos-delay="300"
                    data-aos-offset="0"
                    data-aos-duration="2600">
            </div>
        </div>
    </section>

    <!-- SKILLS | SECTION -->
    <section class="bg-light" id="GetStarted">
        <div class="container py-5">

            <!-- HEADER | GET STARTED -->
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="text-{{ str_replace('bg-', '', $custom_page->background_color) }} fs-1 fw-bold text-uppercase mb-2"
                        data-aos="fade-zoom-in"
                        data-aos-easing="ease-in-back"
                        data-aos-delay="300"
                        data-aos-offset="0"
                        data-aos-duration="2800">
                        Technical Skills
                    </h2>
                    <p class="fs-5 text-{{ str_replace('bg-', '', $custom_page->background_color) }}"
                        data-aos="fade-zoom-in"
                        data-aos-easing="ease-in-back"
                        data-aos-delay="300"
                        data-aos-offset="0"
                        data-aos-duration="3000">
                        Building modern web experiences with cutting-edge technologies
                    </p>
                </div>
            </div>

            <!-- TECHNICAL SKILLS | GET STARTED -->
            <div class="row g-4 mb-5"
                data-aos="fade-zoom-in"
                data-aos-easing="ease-in-back"
                data-aos-delay="300"
                data-aos-offset="0"
                data-aos-duration="3200">
                
                @foreach($home_technical as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="{{ $item->content_theme }} text-white rounded-circle p-2 py-1 me-3">
                                    <i class="{{ $item->content_icon }} fs-5"></i>
                                </div>
                                <h5 class="card-title mb-0 fw-bold">{{ $item->technical_skill }}</h5>
                            </div>
                            <p class="card-text text-muted mb-3">
                                {{ $item->content_data }}
                            </p>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-semibold">Proficiency</span>
                                    <span class="small text-muted">{{ $item->proficiency_level }}%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar {{ $item->content_theme }}" role="progressbar" style="width: {{ $item->proficiency_level }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- FRONT-END DEVELOPMENT | TOOLS AND TECHNOLOGIES -->
            <div class="row"
                data-aos="fade-zoom-in"
                data-aos-easing="ease-in-back"
                data-aos-delay="300"
                data-aos-offset="0"
                data-aos-duration="3400">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="card-title text-{{ str_replace('bg-', '', $custom_page->background_color) }} text-uppercase text-center mb-4 fw-bold">Tools & Technologies</h4>
                            <div class="row g-3">

                                @foreach($home_tool as $item)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <i class="{{ $item->content_icon }} {{ $item->content_theme }} fs-2 me-3"></i>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $item->tool_used }}</h6>
                                            <small class="text-muted">{{ $item->technology_used }}</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection