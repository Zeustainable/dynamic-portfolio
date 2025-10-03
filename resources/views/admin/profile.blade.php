@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <form action="/admin/profile/update" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-header rounded-top bg-dark text-light ps-4 py-3 pb-2">
                        <div class="d-flex justify-content-between">
                            <h6 class="h3 fw-bold">Account Profile</h6>
                            <button type="submit" class="btn btn-light mb-2">
                                <i class="bi bi-arrow-repeat"></i>
                                <span class="ms-2 d-none d-sm-inline">Update Profile</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body card-body-admin-custom p-0">
                        <div class="container-fluid py-3">
                            <div class="row g-4 justify-content-center">

                                <!-- ACCOUNT INFORMATION CARD -->
                                <div class="col-lg-6 col-md-12">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <label class="form-label fw-bold fs-6 pt-2">
                                                <i class="bi bi-person-circle me-2"></i>
                                                Account Information
                                            </label>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-4">
                                                <label for="username" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-at me-1"></i>
                                                    Username
                                                </label>
                                                <input type="text" class="form-control shadow-sm" id="username" name="username" value="{{ auth()->user()->username ?? '' }}" placeholder="Enter username" required>
                                            </div>
                                            <div class="mb-4">
                                                <label for="first_name" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-person me-1"></i>
                                                    First Name
                                                </label>
                                                <input type="text" class="form-control shadow-sm" id="first_name" name="first_name" value="{{ auth()->user()->first_name ?? '' }}" placeholder="Enter first name" required>
                                            </div>
                                            <div class="mb-4">
                                                <label for="last_name" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-person-fill me-1"></i>
                                                    Last Name
                                                </label>
                                                <input type="text" class="form-control shadow-sm" id="last_name" name="last_name" value="{{ auth()->user()->last_name ?? '' }}" placeholder="Enter last name" required>
                                            </div>
                                            <div>
                                                <label for="email_address" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-envelope me-1"></i>
                                                    Email Address
                                                </label>
                                                <input type="email" class="form-control shadow-sm" id="email_address" name="email_address" value="{{ auth()->user()->email_address ?? '' }}" placeholder="Enter email address" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PASSWORD UPDATE CARD -->
                                <div class="col-lg-6 col-md-12">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <label class="form-label fw-bold fs-6 pt-2">
                                                <i class="bi bi-shield-lock me-2"></i>
                                                Change Password
                                            </label>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info mb-4" role="alert">
                                                <small class="mb-0">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    <strong>Note:</strong> Leave password fields blank if you don't want to change your password.
                                                </small>
                                            </div>
                                            <div class="mb-4">
                                                <label for="password" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-lock me-1"></i>
                                                    New Password
                                                </label>
                                                <input type="password" class="form-control shadow-sm" id="password" name="password" placeholder="Enter new password">
                                                <small class="form-text text-muted mt-2 d-block">
                                                    Must be at least 8 characters
                                                </small>
                                            </div>
                                            <div>
                                                <label for="password_confirmation" class="form-label fw-semibold text-dark">
                                                    <i class="bi bi-lock-fill me-1"></i>
                                                    Confirm New Password
                                                </label>
                                                <input type="password" class="form-control shadow-sm" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                                                <small class="form-text text-muted mt-2 d-block">
                                                    Re-enter your new password
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection