<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="generator" content="" />
    <title>Portfolio · {{ $title }}</title>
    <link rel="icon" type="image/x-icon" href="/assets/img/public/logo/logo.png" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body>
    <header id="section-header">
        @include('layout_public.header_script')
        @include('layout_public.header_navigation')
    </header>

    <main id="section-main">
        <div class="page-content">
            @yield('main')
        </div>
    </main>

    <footer id="section-footer">
        @include('layout_public.footer_script')
        @include('layout_public.footer_navigation')
    </footer>

    <a href="#" id="back-to-top" class="d-flex justify-content-center align-items-center position-fixed {{ $custom_page->background_color }} {{ $custom_page->text_color }}">
        <i class="bi bi-chevron-up"></i>
    </a>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>