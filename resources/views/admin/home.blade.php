@extends('layout_private.front')

@section('main_admin')

    <!-- ============================================== FILTER | DROPDOWN SECTION ============================================== -->

    <div class="d-flex gap-2 align-items-center justify-content-between">
        <select id="filter-section" class="form-select mb-4">
            <option value="section-hero" selected>Hero</option>
            <option value="section-technical-skills">Technical Skills</option>
            <option value="section-tools-technologies">Tools and Technologies</option>
        </select>
        <select id="filter-status" class="form-select mb-4">
            <option value="#" selected>All Status</option>
            <option value="hidden">Hidden</option>
            <option value="published">Published</option>
        </select>
    </div>

    <!-- ================================================= HOME | HERO SECTION ================================================= -->

    <div id="section-hero" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <form action="/edit_content/home/hero/1" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-header rounded-top bg-dark text-light ps-4 py-3 pb-2">
                        <div class="d-flex justify-content-between">
                            <h6 class="h3 fw-bold">Home Hero</h6>
                            <button type="submit" class="btn btn-light mb-2">
                                <i class="bi bi-arrow-repeat"></i>
                                <span class="ms-2 d-none d-sm-inline">Update Page</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body card-body-custom p-0">
                        <div class="container-fluid py-3">
                            @foreach($home_hero as $item)
                                <div class="row g-4 justify-content-center">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-header bg-dark text-white d-flex align-items-center">
                                                <label class="form-label fw-bold fs-6 pt-2">
                                                    <i class="bi bi-file-person me-2"></i>
                                                    Profile Information
                                                </label>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-4">
                                                    <label for="applicant_name" class="form-label fw-semibold text-dark">
                                                        <i class="bi bi-person me-1"></i>
                                                        Applicant Name
                                                    </label>
                                                    <input type="text" class="form-control shadow-sm" id="applicant_name" name="applicant_name" value="{{ $item->applicant_name }}" placeholder="Enter applicant name" required>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="applicant_position" class="form-label fw-semibold text-dark">
                                                        <i class="bi bi-briefcase me-1"></i>
                                                        Position / Title
                                                    </label>
                                                    <input type="text" class="form-control shadow-sm" id="applicant_position" name="applicant_position" value="{{ $item->applicant_position }}" placeholder="Enter position or job title" required>
                                                </div>
                                                <div>
                                                    <label for="content_data" class="form-label fw-semibold text-dark">
                                                        <i class="bi bi-card-text me-1"></i>
                                                        Description
                                                    </label>
                                                    <textarea class="form-control shadow-sm" id="content_data" name="content_data" rows="11">{{ $item->content_data }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-12">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-header bg-dark text-white d-flex align-items-center">
                                                <label class="form-label fw-bold fs-6 pt-2">
                                                    <i class="bi bi-image me-2"></i>
                                                    Profile Image
                                                </label>
                                            </div>
                                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-dark mb-2" for="file"><i class="bi bi-cloud-arrow-up me-1"></i> Upload New Profile</label>
                                                    <div class="border rounded p-3 bg-light mb-3">
                                                        <div class="row g-3 align-items-center">
                                                            <div class="col-md-6">
                                                                <div class="text-center">
                                                                    <img src="{{ $item->file_path }}" class="img-fluid rounded shadow-sm" alt="File Preview">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="alert alert-info mb-0 py-2" role="alert">
                                                                    <small class="mb-0">
                                                                        <strong>Current image:</br></strong> {{ $item->complete_file_name ?? 'No file' }}
                                                                    </small>
                                                                </div>
                                                                <span class="mt-3 alert alert-info badge text-wrap">
                                                                    Image must be exactly 1000 × 1300 pixels (JPG or PNG, max 10MB).
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control border-2" id="file" name="file" placeholder="Insert File/Image">
                                                    <small class="form-text text-muted mt-2 d-block">
                                                        Upload a new profile to replace the current one.
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================== HOME | TECHNICAL SKILLS SECTION =========================================== -->

    <div id="section-technical-skills" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Technical Skills</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#homeTechnicalSkillsAddModal">
                            <i class="bi bi-plus-lg"></i>
                            <span class="ms-2 d-none d-sm-inline">Add New Content</span>
                        </button>
                    </div>
                </div>
                <div class="card-body card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-light table-striped text-center">
                            <thead>
                                <tr class="position-sticky top-0 w-100">
                                    <th scope="col">#</th>
                                    <th scope="col">Technical Skill</th>
                                    <th scope="col">Content Theme</th>
                                    <th scope="col">Content Icon</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Proficiency Level</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($home_technical as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->technical_skill }}</td>
                                            <td>
                                                <span class="badge w-100 py-2 {{ $item->content_theme }}">

                                                </span>
                                            </td>
                                            <td><i class="bi bi-{{ $item->content_icon }} fs-5"></i></td>
                                            <td class="text-ellipsis-custom">{{ $item->content_data }}</td>
                                            <td>{{ $item->proficiency_level }}%</td>
                                            <td>
                                                @if($item->content_status === 'hidden')
                                                <span class="badge bg-secondary p-2 px-3 shadow-sm">
                                                    Hidden <i class="bi bi-eye-slash-fill ms-2"></i>
                                                </span>
                                                @else
                                                <span class="badge bg-success p-2 px-3 shadow-sm">
                                                    Published <i class="bi bi-check-circle-fill ms-2"></i>
                                                </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <a href="/admin/home/technical-skill/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/home/technical-skill/{{ $item->id }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn text-white bg-danger p-2 rounded">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD NEW TECHNICAL SKILLS | MODAL -->
    <div class="modal fade" id="homeTechnicalSkillsAddModal" tabindex="-1" aria-labelledby="homeTechnicalSkillsAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/home/technical-skill" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="homeTechnicalSkillsAddModalLabel">Add Home Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="technical_skill">Technical Skill</label>
                            <input type="text" class="form-control" id="technical_skill" name="technical_skill" placeholder="Enter Technical Skill" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_theme">Content Theme</label>
                            <select class="form-select" name="content_theme" id="content_theme" required>
                                <option value="#" selected disabled>Select Theme</option>
                                <option value="bg-light">White</option>
                                <option value="bg-danger">Red</option>
                                <option value="bg-warning">Yellow</option>
                                <option value="bg-success">Green</option>
                                <option value="bg-info">Light Blue</option>
                                <option value="bg-primary">Blue</option>
                                <option value="bg-secondary">Gray</option>
                                <option value="bg-dark">Black</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_icon">Content Icon</label>
                            <input type="text" class="form-control" id="content_icon" name="content_icon" placeholder="Enter Content Icon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_data">Description</label>
                            <textarea class="form-control" name="content_data" id="content_data" required></textarea>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex gap-2 justify-content-between align-items-center">
                                <label class="form-label fw-semibold" for="proficiency_level">Proficiency Level</label>
                                <span id="proficiency_indicator">0%</span>
                            </div>
                            <input type="range" class="form-range" id="proficiency_level" name="proficiency_level" min="0" max="100" value="0" required oninput="document.getElementById('proficiency_indicator').innerText = this.value + '%'">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                            <select class="form-select" name="content_status" id="content_status" required>
                                <option value="#" selected disabled>Select Status</option>
                                <option value="hidden">Hidden</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 mt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Add Content</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ======================================== HOME | TOOLS AND TECHNOLOGIES SECTION ======================================== -->

    <div id="section-tools-technologies" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Tools and Technologies</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#homeToolsTechnologiesAddModal">
                            <i class="bi bi-plus-lg"></i>
                            <span class="ms-2 d-none d-sm-inline">Add New Content</span>
                        </button>
                    </div>
                </div>
                <div class="card-body card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-light table-striped text-center">
                            <thead>
                                <tr class="position-sticky top-0 w-100">
                                    <th scope="col">#</th>
                                    <th scope="col">Tool Used</th>
                                    <th scope="col">Technology Used</th>
                                    <th scope="col">Text Color</th>
                                    <th scope="col">Content Icon</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($home_tool as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->tool_used }}</td>
                                            <td>{{ $item->technology_used }}</td>
                                            <td>
                                                <span class="badge w-100 py-2 {{ $item->content_theme }}">
                                                    {{ $item->content_theme }}
                                                </span>
                                            </td>
                                            <td><i class="bi bi-{{ $item->content_icon }} fs-5"></i></td>
                                            <td>
                                                @if($item->content_status === 'hidden')
                                                <span class="badge bg-secondary p-2 px-3 shadow-sm">
                                                    Hidden <i class="bi bi-eye-slash-fill ms-2"></i>
                                                </span>
                                                @else
                                                <span class="badge bg-success p-2 px-3 shadow-sm">
                                                    Published <i class="bi bi-check-circle-fill ms-2"></i>
                                                </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <a href="/admin/home/tool-technology/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/home/tool-technology/{{ $item->id }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn text-white bg-danger p-2 rounded">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD NEW TOOLS AND TECHNOLOGIES | MODAL -->
    <div class="modal fade" id="homeToolsTechnologiesAddModal" tabindex="-1" aria-labelledby="homeToolsTechnologiesAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/home/tool-technology" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="homeToolsTechnologiesAddModalLabel">Add Home Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="tool_used">Tool Used</label>
                            <input type="text" class="form-control" id="tool_used" name="tool_used" placeholder="Enter Tool Used" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="technology_used">Technology Used</label>
                            <select class="form-select" name="technology_used" id="technology_used" required>
                                <option value="#" selected disabled>Select Technology</option>
                                <option value="Database">Database</option>
                                <option value="Design">Design</option>
                                <option value="Editor">Editor</option>
                                <option value="Framework">Framework</option>
                                <option value="Markup">Markup</option>
                                <option value="Programming">Programming</option>
                                <option value="Styling">Styling</option>
                                <option value="Version Control">Version Control</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_theme">Text Color</label>
                            <select class="form-select" name="content_theme" id="content_theme" required>
                                <option value="#" selected disabled>Select Color</option>
                                <option value="text-light">White</option>
                                <option value="text-danger">Red</option>
                                <option value="text-warning">Yellow</option>
                                <option value="text-success">Green</option>
                                <option value="text-info">Light Blue</option>
                                <option value="text-primary">Blue</option>
                                <option value="text-secondary">Gray</option>
                                <option value="text-dark">Black</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_icon">Content Icon</label>
                            <input type="text" class="form-control" id="content_icon" name="content_icon" placeholder="Enter Content Icon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                            <select class="form-select" name="content_status" id="content_status" required>
                                <option value="#" selected disabled>Select Status</option>
                                <option value="hidden">Hidden</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 mt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-dark">Add Content</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection