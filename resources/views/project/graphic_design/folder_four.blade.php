@extends('layout_public.front')

@section('main')
    <!-- ========================================= ASSETS (STYLESHEET) ======================================== -->

    <link rel="stylesheet" href="/assets/css/Project/Card_stylesheet.css" />

    <!-- ====================================================================================================== -->

    <section class="container mt-custom">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/project" class="text-primary">Project</a></li>
                <li class="breadcrumb-item"><a href="/graphic_design" class="text-primary">Graphic Design</a></li>
                <li class="breadcrumb-item" aria-current="page"><span class="text-secondary">Freelance Projects</span></li>
            </ol>
        </nav>
    </section>

    <section class="container mb-5">
        <div class="d-flex justify-content-between mt-4">
            <h1 class="fs-3">Freelance Projects</h1>
            <div>
                <button class="btn btn-primary border border-1"><i class="bi bi-grid-3x3-gap"></i></button>
                <button class="btn btn-white border border-1"><i class="bi bi-list"></i></button>
            </div>
        </div>
        <hr class="mt-2 my-4" />

        <div class="content-section">
            <div class="row">
                @foreach($data as $item)
                    <div class="col-md-3 mb-3" data-bs-toggle="modal" data-bs-target="#viewDetailsModal{{ $item->id }}">
                        <div class="card card-custom mb-3 position-relative">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                                    <img src="/assets/img/public/default/pdf-default-img.png" class="img-fluid img-custom rounded-top" alt="..." width="600" height="180">
                                @else
                                    <img src="{{ $item->file_path }}" class="img-fluid img-custom rounded-top" alt="..." width="600" height="180">
                                @endif
                                <div class="div-dot m-2 px-2 py-1 position-absolute top-0 end-0 bg-white rounded-circle">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </div>
                            </div>
                            <div class="card-footer">
                                <span class="fs-custom fw-medium">{{ $item->complete_file_name }}</span><br/>
                                <span class="fs-sub-custom text-secondary">
                                    @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                                        <span class="text-uppercase">
                                            {{ $item->file_type }}
                                        </span>
                                        Document
                                    @else
                                        <span class="text-uppercase">
                                            {{ $item->file_type }}
                                        </span>
                                        Image
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- DYNAMIC | MODAL -->
    @foreach($data as $item)
        <div class="modal fade" id="viewDetailsModal{{ $item->id }}" tabindex="-1" aria-labelledby="viewDetailsModal{{ $item->id }}Label" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header border-bottom-0 bg-secondary text-white py-2 px-3">
                        <div class="d-flex align-items-center">
                            @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                                <i class="bi bi-file-earmark-pdf-fill small me-2"></i>
                            </small>
                            @else
                                <i class="bi bi-image-fill small me-2"></i>
                            </small>
                            @endif
                            <h1 class="modal-title small fw-bold mb-0" id="viewDetailsModal{{ $item->id }}Label">{{ $item->complete_file_name }}</h1>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-2 pb-0">
                        @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                            <div class="ratio ratio-4x3">
                                <embed src="{{ $item->file_path }}" 
                                    class="w-100 h-100 rounded" 
                                    type="application/pdf">
                            </div>
                        @else
                            <img src="{{ $item->file_path }}" class="img-fluid rounded w-100" alt="..." width="600" height="180">
                        @endif
                    </div>
                    <div class="modal-footer bg-light border-0 py-2">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                                <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                <span class="text-uppercase">
                                    {{ $item->file_type }}
                                </span>
                                Document
                            </small>
                            @else
                                <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                <span class="text-uppercase">
                                    {{ $item->file_type }}
                                </span>
                                Image
                            </small>
                            @endif
                            <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg me-1"></i>Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection