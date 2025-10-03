@extends('layout_public.front')

@section('main')
    <!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

    <link rel="stylesheet" href="/assets/css/Mobile_responsive/Home/Contact_stylesheet.css" />
<!-- Add Bootstrap Icons CDN in your layout file if not already included -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- ====================================================================================================== -->

    <section class="public-header position-relative d-flex justify-content-center align-items-center bg-dark">
        <img src="/assets/img/public/wallpaper/contact-wallpaper.png" class="img-fluid w-100 opacity-50" alt="Responsive image">
        <div class="position-absolute">
            <span class="fs-1 text-light text-uppercase custom-text-shadow"
                data-aos="fade-zoom-in"
                data-aos-easing="ease-in-back"
                data-aos-delay="300"
                data-aos-offset="0"
                data-aos-duration="1400">
                Contact
            </span>
        </div>
    </section>

    <section class="container my-5">
        <div class="content-section">
            <div class="row g-3">

                @foreach($contact as $item)
                    <div class="col-md-4 mb-4"
                        data-aos="fade-up"
                        data-aos-anchor-placement="center-bottom"
                        data-aos-duration="1400">
                        <div class="card shadow-sm">
                            <img src="{{ $item->file_path }}" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->contact_name }}</h5>
                                <p class="card-text">{{ $item->contact_description }}</p>
                                <div class="d-flex">
                                    <a href="{{ $item->contact_url }}" class="text-decoration-none btn btn-{{ $preferred_color }} me-2 w-100" target="_blank">Proceed</a>
                                    <a onclick="copyURL('{{ $item->contact_url }}')" class="text-decoration-none btn btn-light border border-2" target="_blank">
                                        <i class="bi bi-clipboard-fill text-dark"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-3">
                <div class="col-md-8">

                    <!-- LOCATION -->
                    @foreach($location as $item)
                        <div class="card h-100 shadow-sm"
                            data-aos="fade-up"
                            data-aos-anchor-placement="center-bottom"
                            data-aos-duration="1400">
                            <iframe src="{{ $item->location_embed }}" class="rounded-top" width="auto" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold mb-3">
                                    <i class="bi bi-geo-alt-fill text-{{ $preferred_color }} me-2"></i>Location
                                </h5>
                                <p class="card-text text-muted mb-4">{{ $item->location_description }}</p>
                                <a href="{{ $item->location_url }}" class="text-decoration-none btn btn-{{ $preferred_color }} w-100" target="_blank">
                                    <i class="bi bi-map-fill me-3"></i>View on Google Maps
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-4">

                    <!-- CONTACT FORM -->
                    <div class="card h-100 shadow-sm"
                        data-aos="fade-up"
                        data-aos-anchor-placement="center-bottom"
                        data-aos-duration="1400">
                        <div class="card-body d-flex flex-column">
                            <div class="text-center mb-4">
                                <div class="bg-{{ $preferred_color }} bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                    <i class="bi bi-envelope-fill text-{{ $preferred_color }} fs-2"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Get in Touch</h5>
                                <p class="text-muted small mb-0">I'd love to hear from you!</p>
                            </div>
                            
                            <form id="contactForm" class="flex-grow-1 d-flex flex-column">
                                <div class="mb-3">
                                    <label for="fullName" class="form-label fw-semibold small">
                                        <i class="bi bi-person-fill text-{{ $preferred_color }} me-2"></i>Full Name
                                    </label>
                                    <input type="text" class="form-control border-2" id="fullName" placeholder="Naruto Uzumaki" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold small">
                                        <i class="bi bi-envelope-fill text-{{ $preferred_color }} me-2"></i>Email Address
                                    </label>
                                    <input type="email" class="form-control border-2" id="email" placeholder="naruto.uzumaki@example.com" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label fw-semibold small">
                                        <i class="bi bi-chat-left-text-fill text-{{ $preferred_color }} me-2"></i>Subject
                                    </label>
                                    <input type="text" class="form-control border-2" id="subject" placeholder="How can I help you?" required>
                                </div>
                                
                                <div class="mb-3 flex-grow-1 d-flex flex-column">
                                    <label for="message" class="form-label fw-semibold small">
                                        <i class="bi bi-pencil-fill text-{{ $preferred_color }} me-2"></i>Message
                                    </label>
                                    <textarea class="form-control border-2 flex-grow-1" id="message" placeholder="Write your message here..." required style="min-height: 5vh; resize: none;"></textarea>
                                </div>
                                
                                <div id="formAlert" class="alert d-none mb-3" role="alert"></div>
                                
                                <button type="submit" class="text-decoration-none btn btn-{{ $preferred_color }} me-2 w-100" id="submitBtn">
                                    <span id="btnText">
                                        <i class="bi bi-send-fill me-3"></i>Send Message
                                    </span>
                                    <span id="btnSpinner" class="d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Sending...
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection