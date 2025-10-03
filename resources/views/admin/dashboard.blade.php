@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header rounded-top bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Dashboard Page</h6>
                        <button type="submit" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#homeTechnicalSkillsAddModal">
                            <i class="bi bi-arrow-repeat"></i>
                            <span class="ms-2 d-none d-sm-inline">Refresh Page</span>
                        </button>
                    </div>
                </div>
                <div class="card-body card-body-admin-custom">

                </div>
            </div>
        </div>
    </div>
@endsection