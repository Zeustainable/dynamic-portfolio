@extends('layout_public.front')

@section('main')
    <section class="public-header position-relative d-flex justify-content-center align-items-center bg-dark">
        <img src="/assets/img/public/wallpaper/home-wallpaper.png" class="img-fluid w-100 opacity-50" alt="Responsive image">
        <div class="position-absolute">
            <span class="fs-1 text-light text-uppercase custom-text-shadow">Web Design</span>
        </div>
    </section>

    <section class="container mt-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/project" class="text-primary">Project</a></li>
                <li class="breadcrumb-item" aria-current="page"><span class="text-secondary">Web Design</span></li>
            </ol>
        </nav>
    </section>

    <section class="container mb-5">
        <div class="content-section">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Date Modified</th>
                        <th scope="col">Type</th>
                        <th scope="col">File Size</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($web_design as $item)
                        <tr class="csr-pointer" data-bs-toggle="modal" data-bs-target="#viewDetailsModal{{ $item->id }}">
                            <td>
                                <i class="bi bi-file-earmark-code-fill text-primary me-2"></i>
                                <span class="text-black">{{ $item->project_name }}</span>
                            </td>
                            <td>{{ (new DateTime($item->date_modified))->format('m/d/Y h:i a') }}</td>
                            <td>{{ $item->project_type }}</td>
                            <td class="text-uppercase">{{ $item->file_size }}</td>
                            <!-- <td><i class="bi bi-three-dots-vertical"></i></td> -->
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- DYNAMIC | MODAL -->
    @foreach($web_design as $item)
        <div class="modal fade" id="viewDetailsModal{{ $item->id }}" tabindex="-1" aria-labelledby="viewDetailsModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom-0 bg-secondary text-white py-2 px-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-code-fill small me-2"></i>
                            <h1 class="modal-title small fw-bold mb-0" id="viewDetailsModalLabel">{{ $item->project_name }}</h1>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-2 pb-0">

                        <!-- MOBILE VIEW -->
                        <div class="ratio d-md-none overflow-hidden" style="--bs-aspect-ratio: 180%;">
                            <iframe src="{{ $item->project_url }}" allowTransparency="true" frameborder="0" class="rounded"></iframe>
                        </div>

                        <!-- DESKTOP/TABLET VIEW -->
                        <div class="ratio d-none d-md-block overflow-hidden" style="--bs-aspect-ratio: 100%;">
                            <iframe src="{{ $item->project_url }}" allowTransparency="true" frameborder="0" class="rounded"></iframe>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-2">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                {{ $item->project_type }}
                            </small>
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