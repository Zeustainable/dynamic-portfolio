@extends('layout_public.front')

@section('main')
    <!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

    <link rel="stylesheet" href="/assets/css/Home/About_stylesheet.css" />
    <link rel="stylesheet" href="/assets/css/Mobile_responsive/Home/About_stylesheet.css" />

    <!-- ========================================= ASSETS (JAVASCRIPT) ======================================== -->

    <script src="/assets/js/Home/About_script.js" type="text/javascript"></script>

    <!-- ====================================================================================================== -->

    <section class="container mt-custom"
        data-aos="fade-zoom-in"
        data-aos-easing="ease-in-back"
        data-aos-delay="300"
        data-aos-offset="0"
        data-aos-duration="1400">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/about" class="text-primary">About</a></li>
                <li class="breadcrumb-item" aria-current="page"><span class="text-secondary">Resume</span></li>
            </ol>
        </nav>
    </section>

    <section class="container mb-3">
        <div class="d-flex justify-content-between mt-4"
            data-aos="fade-zoom-in"
            data-aos-easing="ease-in-back"
            data-aos-delay="300"
            data-aos-offset="0"
            data-aos-duration="1400">
            <h1 class="fs-3">Resume</h1>
        </div>
        <hr class="mt-2 my-4"
            data-aos="fade-zoom-in"
            data-aos-easing="ease-in-back"
            data-aos-delay="300"
            data-aos-offset="0"
            data-aos-duration="1600"/>

        <div class="accordion" id="accordionExample"
            data-aos="fade-zoom-in"
            data-aos-easing="ease-in-back"
            data-aos-delay="300"
            data-aos-offset="0"
            data-aos-duration="1800">

            <!-- ACCORDION | RESUME -->
            <div class="accordion-item shadow-sm">
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="container print-start my-4">
                            <div class="text-center mb-3">
                                @foreach($resume_header as $item)
                                    @if($item->content_category == 'A')
                                        <h1 class="text-uppercase fs-3 fw-bolder">{{ $item->content_title }}</h1>
                                    @endif
                                @endforeach

                                <div class="d-flex justify-content-center gap-3 gap-md-5 flex-wrap contact-links">
                                    @foreach($resume_header as $item)
                                        @if($item->content_category == 'B')
                                            <a class="text-decoration-none text-dark" href="mailto:{{ $item->content_url }}">
                                                <i class="bi bi-envelope-fill text-primary"></i> {{ $item->content_title }}
                                            </a>
                                        @elseif($item->content_category == 'C')
                                            <a class="text-decoration-none text-dark" href="tel:{{ $item->content_url }}">
                                                <i class="bi bi-telephone-fill text-primary"></i> {{ $item->content_title }}
                                            </a>
                                        @elseif($item->content_category == 'D')
                                            <a class="text-decoration-none text-dark" href="{{ $item->content_url }}" target="_blank">
                                                <i class="bi bi-linkedin text-primary"></i> {{ $item->content_title }}
                                            </a>
                                        @elseif($item->content_category == 'E')
                                            <a class="text-decoration-none text-dark" href="{{ $item->content_url }}" target="_blank">
                                                <i class="bi bi-github text-primary"></i> {{ $item->content_title }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <div class="container px-2 px-md-5">
                                <span class="text-primary fs-5 fw-bolder section-header">OBJECTIVE</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    @foreach($resume_header as $item)
                                        @if($item->content_category == 'F')
                                            <p>
                                                {{ $item->content_url }}
                                            </p>
                                        @endif
                                    @endforeach
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">SKILLS AND PROFICIENCIES</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'A')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'A')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'A')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">WORK EXPERIENCE</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'B')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'B')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'B')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">EDUCATIONAL BACKGROUND</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'C')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'C')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'C')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">PROJECT</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'D')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'D')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'D')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">AFFILIATIONS</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'E')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'E')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'E')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <span class="text-primary fs-5 fw-bolder section-header">AWARDS AND ACHIEVEMENTS</span>
                                <hr class="hr-custom bg-dark opacity-100 rounded mt-1 mb-3" style="height: 3px;">
                                <div class="mb-4">
                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'F')
                                                @if($item->format_type == 'A')
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>

                                    @foreach($resume_body as $item)
                                            @if($item->content_category == 'F')
                                            @if($item->format_type == 'B')
                                                <div>
                                                    <span class="fw-bold">{{ $item->content_title }}</span>
                                                    <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                </div>
                                                <ul>
                                                    @foreach(explode('=', $item->content_data) as $line)
                                                        @if(trim($line) !== '')
                                                            <li>{{ trim($line) }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach

                                    <ul>
                                        @foreach($resume_body as $item)
                                            @if($item->content_category == 'F')
                                                @if($item->format_type == 'C')
                                                    <li>
                                                        <span>{{ $item->content_data }}</span>
                                                        <span class="float-end">{{ $item->from_month }} {{ $item->from_year }} – {{ $item->to_month }} {{ $item->to_year }}</span>
                                                    </li>
                                                @endif
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center align-items-center">
                                <button type="button" onclick="btnDownload()" class="w-100 rounded border-0 bg-primary text-white py-3 mt-5 fw-bold"><i class="bi bi-download me-3"></i>Download Resume</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection