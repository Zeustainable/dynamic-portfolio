@extends('layout_public.front')

@section('main')
    <!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

    <link rel="stylesheet" href="/assets/css/Mobile_responsive/Home/Contact_stylesheet.css" />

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
            <div class="row">

                @foreach($contact as $item)
                    <div class="col-md-4 mb-4"
                        data-aos="fade-up"
                        data-aos-anchor-placement="center-bottom"
                        data-aos-duration="1400">
                        <div class="card">
                            <img src="{{ $item->file_path }}" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->contact_name }}</h5>
                                <p class="card-text">{{ $item->contact_description }}</p>
                                <div class="d-flex">
                                    <a href="{{ $item->contact_url }}" class="text-decoration-none btn btn-primary me-2 w-100" target="_blank">Proceed</a>
                                    <a onclick="copyURL('{{ $item->contact_url }}')" class="text-decoration-none btn btn-light border border-2" target="_blank">
                                        <i class="bi bi-clipboard-fill text-dark"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- LOCATION -->
            @foreach($location as $item)
                <div class="card"
                    data-aos="fade-up"
                    data-aos-anchor-placement="center-bottom"
                    data-aos-duration="1400">
                        <iframe src="{{ $item->location_embed }}" class="rounded-top" width="auto" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="card-body">
                        <h5 class="card-title">Location</h5>
                        <p class="card-text">{{ $item->location_description }}</p>
                        <a href="{{ $item->location_url }}" class="text-decoration-none btn btn-primary btn-custom" target="_blank">View on Google Maps</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection