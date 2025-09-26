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
            <div class="card"
                data-aos="fade-up"
                data-aos-anchor-placement="center-bottom"
                data-aos-duration="1400">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d61831.81366559181!2d120.85174048934337!3d14.39898868099878!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397d252b84f3c11%3A0x38b0f2e1f833e8df!2sImus%20City%2C%20Cavite!5e0!3m2!1sen!2sph!4v1750165524259!5m2!1sen!2sph" class="rounded-top" width="auto" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="card-body">
                    <h5 class="card-title">Location</h5>
                    <p class="card-text">I’m currently based in Imus City, Cavite — a growing hub of creativity and innovation just south of Metro Manila.</p>
                    <a href="https://maps.app.goo.gl/JCb7zJiZA2SYMu4c9" class="text-decoration-none btn btn-primary btn-custom" target="_blank">View on Google Maps</a>
                </div>
            </div>
        </div>
    </section>
@endsection