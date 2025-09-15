<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="generator" content="" />
    <title>Admin · {{ $title }}</title>
    <link rel="icon" type="image/x-icon" href="/assets/img/public/logo/logo.png" />
</head>
<body>
    <header id="section-header">
        @include('layout_private.header_script')
        @include('layout_private.sidebar_navigation')
    </header>

    <main id="section-main">
        <div class="page-content">
            @include('layout_private.main_admin')
        </div>
    </main>

    <footer id="section-footer">
        @include('layout_private.footer_script')
    </footer>

    <a href="#" id="back-to-top" class="d-flex justify-content-center align-items-center position-fixed">
        <i class="bi bi-chevron-up"></i>
    </a>
</body>
</html>