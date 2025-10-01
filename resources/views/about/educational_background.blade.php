@extends('layout_public.front')

@section('main')
    <section class="container mt-custom"
        data-aos="fade-zoom-in"
        data-aos-easing="ease-in-back"
        data-aos-delay="300"
        data-aos-offset="0"
        data-aos-duration="1400">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/about" class="text-primary">About</a></li>
                <li class="breadcrumb-item" aria-current="page"><span class="text-secondary">Educational Background</span></li>
            </ol>
        </nav>
    </section>

    <section class="container my-3">
        <div class="d-flex justify-content-between mt-4"
            data-aos="fade-zoom-in"
            data-aos-easing="ease-in-back"
            data-aos-delay="300"
            data-aos-offset="0"
            data-aos-duration="1400">
            <h1 class="fs-3">Educational Background</h1>
        </div>
        <hr class="mt-2 my-4"
            data-aos="fade-zoom-in"
            data-aos-easing="ease-in-back"
            data-aos-delay="300"
            data-aos-offset="0"
            data-aos-duration="1600"/>

        <div class="content-section">
            <div class="row">
                @foreach($educational_background as $item)
                    <div class="col-md-4 mb-4"
                        data-aos="fade-zoom-in"
                        data-aos-easing="ease-in-back"
                        data-aos-delay="300"
                        data-aos-offset="0"
                        data-aos-duration="1800">
                        <div class="card">
                            <img src="{{ $item->file_path }}" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->content_title }}</h5>
                                <p class="card-text text-justify">
                                    {{ $item->content_data }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection