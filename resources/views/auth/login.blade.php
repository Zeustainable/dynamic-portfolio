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
    <style>
        body {
            background-color: #212429ee !important;
        }
    </style>
</head>
<body>
    <header id="section-header">
        @include('layout_public.header_script')
    </header>

    <main id="section-main">
        <div class="page-content">
            <div class="d-flex justify-content-center align-items-center vh-100">
                <form action="/verify/login" method="POST">
                    @csrf
                    <div class="card shadow border-0 w-100 rounded" data-bs-theme="dark" style="max-width: 400px;">
                        <div class="card-header p-4 rounded-top border-0">
                            <h1 class="h3 fw-bold text-uppercase text-info mb-1">Sign In</h1>
                            <span class="small">Satsatin Portfolio</span>
                        </div>
                        <div class="card-body p-4 pt-3 pb-1 border-0">
                            <label for="username" class="form-label small">Username</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control" placeholder="Username" name="username" id="username" required>
                            </div>

                            <label for="password" class="form-label small">Password</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
                            </div>
                        </div>
                        <div class="card-footer px-4 py-3 rounded-bottom border-0">
                            <button type="submit" class="btn btn-info fw-semibold w-100">Log In</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer id="section-footer">
        @include('layout_public.footer_script')
    </footer>
</body>
</html>