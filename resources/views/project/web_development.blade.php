@extends('layout_public.front')

@section('main')
    <section class="public-header position-relative d-flex justify-content-center align-items-center bg-dark">
        <img src="/assets/img/public/wallpaper/home-wallpaper.png" class="img-fluid w-100 opacity-50" alt="Responsive image">
        <div class="position-absolute">
            <span class="fs-1 text-light text-uppercase custom-text-shadow">Web Development</span>
        </div>
    </section>

    <section class="container mt-4">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/project" class="text-primary">Project</a></li>
                <li class="breadcrumb-item" aria-current="page"><span class="text-secondary">Web Development</span></li>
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
                    @foreach($web_development as $item)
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
    @foreach($web_development as $item)
        <div class="modal fade" id="viewDetailsModal{{ $item->id }}" tabindex="-1" aria-labelledby="viewDetailsModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    
                    <!-- HEADER | MODAL -->
                    <div class="modal-header border-bottom-0 bg-secondary text-white py-2 px-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-code-fill small me-2"></i>
                            <h1 class="modal-title small fw-bold mb-0" id="viewDetailsModalLabel">{{ $item->project_name }}</h1>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- BODY | MODAL -->
                    <div class="modal-project-body-custom modal-body p-2 pb-0">

                        <!-- MOBILE VIEW -->
                        <div class="ratio d-md-none overflow-hidden" style="--bs-aspect-ratio: 180%;">
                            <iframe src="{{ $item->project_url }}" allowTransparency="true" frameborder="0" class="rounded"></iframe>
                        </div>

                        <!-- DESKTOP/TABLET VIEW -->
                        <div class="ratio d-none d-md-block overflow-hidden" style="--bs-aspect-ratio: 100%;">
                            <iframe src="{{ $item->project_url }}" allowTransparency="true" frameborder="0" class="rounded"></iframe>
                        </div>

                        <!-- PROJECT SPECIFICATIONS TABLE -->
                        <div class="mt-3 p-3 bg-transparent rounded">
                            <h6 class="text-secondary mb-3 fw-bold">
                                <i class="bi bi-gear-fill me-2"></i>Project Specifications
                            </h6>
                            
                            <div class="row g-3">
                                
                                <!-- WEB TECHNOLOGIES -->
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-primary text-white py-2 border-bottom-0">
                                            <h6 class="mb-0 small fw-bold">
                                                <i class="bi bi-code-slash me-2"></i>Web Technologies
                                            </h6>
                                        </div>
                                        <div class="card-body p-2">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td class="small fw-medium">HTML</td>
                                                            <td class="text-end">
                                                                @if($item->html_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">CSS</td>
                                                            <td class="text-end">
                                                                @if($item->css_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">Bootstrap</td>
                                                            <td class="text-end">
                                                                @if($item->bootstrap_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">JavaScript</td>
                                                            <td class="text-end">
                                                                @if($item->javascript_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">API</td>
                                                            <td class="text-end">
                                                                @if($item->api_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">GitHub</td>
                                                            <td class="text-end">
                                                                @if($item->github_content == 1)
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TECHNICAL DETAILS -->
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-primary text-white py-2 border-bottom-0">
                                            <h6 class="mb-0 small fw-bold">
                                                <i class="bi bi-cpu me-2"></i>Technical Details
                                            </h6>
                                        </div>
                                        <div class="card-body p-2">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td class="small fw-medium">Programming Language</td>
                                                            <td class="text-end">
                                                                @if($item->database_detail == 'N/A')
                                                                    <span class="badge bg-warning text-dark">N/A</span>
                                                                @else
                                                                    <span class="badge bg-success">{{ $item->project_type }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">Database</td>
                                                            <td class="text-end">
                                                                @if($item->database_detail == 'N/A')
                                                                    <span class="badge bg-warning text-dark">N/A</span>
                                                                @else
                                                                    <span class="badge bg-success">{{ $item->database_detail }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">Mobile Responsive</td>
                                                            <td class="text-end">
                                                                @if($item->mobile_detail == '1')
                                                                    <span class="badge bg-success">YES</span>
                                                                @else
                                                                    <span class="badge bg-danger">NO</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">Static/Dynamic</td>
                                                            <td class="text-end">
                                                                @if($item->interactive_detail == 'Static')
                                                                    <span class="badge bg-secondary">STATIC</span>
                                                                @else
                                                                    <span class="badge bg-info">DYNAMIC</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">System Type</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-primary">{{ $item->system_detail }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="small fw-medium">Framework</td>
                                                            <td class="text-end">
                                                                @if($item->framework_detail == 'N/A')
                                                                    <span class="badge bg-warning text-dark">N/A</span>
                                                                @else
                                                                    <span class="badge bg-info">{{ $item->framework_detail }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FOOTER | MODAL -->
                    <div class="modal-footer bg-light border-0 py-2">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                {{ $item->project_type }}
                            </small>
                            <div class="d-flex gap-2">
                                <a href="{{ $item->project_url }}" target="_blank" class="btn btn-secondary btn-sm px-4">
                                    <i class="bi bi-box-arrow-up-right me-2"></i>Open External
                                </a>
                                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg me-1"></i>Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection