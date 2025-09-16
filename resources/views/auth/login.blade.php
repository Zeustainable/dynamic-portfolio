@extends('layout_public.header_script')
@extends('layout_public.footer_script')

<style>
    body {
        background-color: #212429 !important;
    }
</style>

<div class="d-flex justify-content-center align-items-center vh-100">
    <form action="#" method="GET">
        <div class="card shadow border-0 w-100 rounded" data-bs-theme="dark" style="max-width: 400px;">
            <div class="card-header p-4 rounded-top border-0">
                <h1 class="h3 fw-bold text-uppercase text-info">Sign In</h1>
                <span class="small">Satsatin Portfolio</span>
            </div>
            <div class="card-body p-4 pt-3 pb-1 border-0">
                <label for="username" class="form-label">Username</label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control" placeholder="Username" id="username" required>
                </div>

                <label for="password" class="form-label">Password</label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" placeholder="Password" id="password" required>
                </div>
            </div>
            <div class="card-footer px-4 py-3 rounded-bottom border-0">
                <button type="submit" class="btn btn-info fw-bold w-100">Log In</button>
            </div>
        </div>
    </form>
</div>