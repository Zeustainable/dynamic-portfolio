<!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

<link rel="stylesheet" href="/assets/css/Header_footer/Footer_stylesheet.css" />
<link rel="stylesheet" href="/assets/css/Mobile_responsive/Header_footer/Footer_stylesheet.css" />

<!-- ====================================================================================================== -->

<section class="section-footer container-fluid {{ $custom_page->background_color }} py-5">
    <section class="container">
        <div class="row align-items-center">

            <!-- COLUMN ONE | LEFT SIDE -->
            <div class="col-md-6 text-md-start text-center mb-3 mb-md-0">
                <h1 class="{{ $custom_page->text_color }} fs-3 fw-bolder mb-0">{{ $custom_page->footer_main_text }}</h1>
                <p class="{{ $custom_page->text_color }} fs-6 fw-light mb-0">© {{ date('Y') }} {{ $custom_page->footer_sub_text }}. All rights reserved.</p>
            </div>

            <!-- COLUMN TWO | RIGHT SIDE -->
            <div class="col-md-6 d-flex justify-content-md-end justify-content-center align-items-center gap-3">
                <a href="{{ $custom_page->url_slot_one }}" target="_blank"><i class="fs-4 {{ $custom_page->text_color }} bi bi-{{ $custom_page->icon_slot_one }}"></i></a>
                <a href="{{ $custom_page->url_slot_two }}" target="_blank"><i class="fs-4 {{ $custom_page->text_color }} bi bi-{{ $custom_page->icon_slot_two }}"></i></a>
                <a href="mailto:{{ $custom_page->url_slot_three }}"><i class="fs-4 {{ $custom_page->text_color }} bi bi-{{ $custom_page->icon_slot_three }}"></i></a>
                <a href="{{ $custom_page->url_slot_four }}" target="_blank"><i class="fs-4 {{ $custom_page->text_color }} bi bi-{{ $custom_page->icon_slot_four }}"></i></a>
            </div>
        </div>
    </section>
</section>

<!-- ================================================================================================= -->