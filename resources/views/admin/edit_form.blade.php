@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">    
            <div class="card rounded shadow">
                @switch($active)

                    {{-- EDIT | HOME HEADER - PAGE --}}
                    @case('admin_home')
                        <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="h3 fw-bold">{{ $title }}</h6>
                                <form action="/delete_content/home/{{ $page_type }}/{{ $data->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                        <i class="bi bi-trash-fill"></i>
                                        <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @break

                    {{-- EDIT | ABOUT HEADER - PAGE --}}
                    @case('admin_about')
                        <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="h3 fw-bold">{{ $title }}</h6>
                                <form action="/delete_content/about/{{ $page_type }}/{{ $data->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                        <i class="bi bi-trash-fill"></i>
                                        <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @break

                    {{-- EDIT | PROJECT HEADER - PAGE --}}
                    @case('admin_project')
                        <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="h3 fw-bold">{{ $title }}</h6>
                                <form action="/delete_content/project/{{ $page_type }}/{{ $data->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                        <i class="bi bi-trash-fill"></i>
                                        <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @break

                    {{-- EDIT | CONTACT HEADER - PAGE --}}
                    @case('admin_contact')
                        <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="h3 fw-bold">{{ $title }}</h6>
                                <form action="/delete_content/contact/{{ $data->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                        <i class="bi bi-trash-fill"></i>
                                        <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @break
                @endswitch

                @switch($title)

                    {{-- ===================================== HOME - PAGE ===================================== --}}

                    {{-- EDIT | HOME - TECHNICAL SKILLS PAGE --}}
                    @case('Edit Technical Skills')
                        <form action="/edit_content/home/technical-skill/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="column">
                                            <div class="row-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="technical_skill">Technical Skills</label>
                                                    <input type="text" class="form-control" id="technical_skill" name="technical_skill" value="{{ $data->technical_skill }}" placeholder="Enter Technical Skill" required>
                                                </div>
                                            </div>
                                            <div class="row-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="content_theme">Content Theme</label>
                                                    <select class="form-select" name="content_theme" id="content_theme" required>
                                                        <option value="#" selected disabled>Select Theme</option>
                                                        <option {{ $data->content_theme == 'bg-light' ? 'selected' : '' }} value="bg-light">White</option>
                                                        <option {{ $data->content_theme == 'bg-danger' ? 'selected' : '' }} value="bg-danger">Red</option>
                                                        <option {{ $data->content_theme == 'bg-warning' ? 'selected' : '' }} value="bg-warning">Yellow</option>
                                                        <option {{ $data->content_theme == 'bg-success' ? 'selected' : '' }} value="bg-success">Green</option>
                                                        <option {{ $data->content_theme == 'bg-info' ? 'selected' : '' }} value="bg-info">Light Blue</option>
                                                        <option {{ $data->content_theme == 'bg-primary' ? 'selected' : '' }} value="bg-primary">Blue</option>
                                                        <option {{ $data->content_theme == 'bg-secondary' ? 'selected' : '' }} value="bg-secondary">Gray</option>
                                                        <option {{ $data->content_theme == 'bg-dark' ? 'selected' : '' }} value="bg-dark">Black</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="content_icon">Content Icon</label>
                                                    <input type="text" class="form-control" id="content_icon" name="content_icon" value="{{ $data->content_icon }}" placeholder="Enter Content Icon" required>
                                                </div>
                                            </div>
                                            <div class="row-md-3">
                                                <div class="mb-3">
                                                    <div class="d-flex gap-2 justify-content-between align-items-center">
                                                        <label class="form-label fw-semibold" for="proficiency_level">Proficiency Level</label>
                                                        <span id="proficiency_indicator">{{ $data->proficiency_level }}%</span>
                                                    </div>
                                                    <input type="range" class="form-range" id="proficiency_level" name="proficiency_level" min="0" max="100" value="{{ $data->proficiency_level }}" required oninput="document.getElementById('proficiency_indicator').innerText = this.value + '%'">
                                                </div>
                                            </div>
                                            <div class="row-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                                    <select class="form-select" name="content_status" id="content_status" required>
                                                        <option value="#" selected disabled>Select Status</option>
                                                        <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                                        <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_data">Description</label>
                                            <textarea class="form-control" name="content_data" id="content_data" style="min-height: 50vh;" required>{{ $data->content_data }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/home" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | HOME - TOOLS AND TECHNOLOGIES PAGE --}}
                    @case('Edit Tools and Technologies')
                        <form action="/edit_content/home/tool-technology/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="tool_used">Tool Used</label>
                                    <input type="text" class="form-control" id="tool_used" name="tool_used" value="{{ $data->tool_used }}" placeholder="Enter Tool/Technology Used" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="technology_used">Technology Used</label>
                                    <select class="form-select" name="technology_used" id="technology_used" required>
                                        <option value="#" selected disabled>Select Technology</option>
                                        <option {{ $data->technology_used == 'Database' ? 'selected' : '' }} value="Database">Database</option>
                                        <option {{ $data->technology_used == 'Design' ? 'selected' : '' }} value="Design">Design</option>
                                        <option {{ $data->technology_used == 'Editor' ? 'selected' : '' }} value="Editor">Editor</option>
                                        <option {{ $data->technology_used == 'Framework' ? 'selected' : '' }} value="Framework">Framework</option>
                                        <option {{ $data->technology_used == 'Markup' ? 'selected' : '' }} value="Markup">Markup</option>
                                        <option {{ $data->technology_used == 'Programming' ? 'selected' : '' }} value="Programming">Programming</option>
                                        <option {{ $data->technology_used == 'Styling' ? 'selected' : '' }} value="Styling">Styling</option>
                                        <option {{ $data->technology_used == 'Version Control' ? 'selected' : '' }} value="Version Control">Version Control</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_theme">Text Color</label>
                                    <select class="form-select" name="content_theme" id="content_theme" required>
                                        <option value="#" selected disabled>Select Color</option>
                                        <option {{ $data->content_theme == 'text-light' ? 'selected' : '' }} value="text-light">White</option>
                                        <option {{ $data->content_theme == 'text-danger' ? 'selected' : '' }} value="text-danger">Red</option>
                                        <option {{ $data->content_theme == 'text-warning' ? 'selected' : '' }} value="text-warning">Yellow</option>
                                        <option {{ $data->content_theme == 'text-success' ? 'selected' : '' }} value="text-success">Green</option>
                                        <option {{ $data->content_theme == 'text-info' ? 'selected' : '' }} value="text-info">Light Blue</option>
                                        <option {{ $data->content_theme == 'text-primary' ? 'selected' : '' }} value="text-primary">Blue</option>
                                        <option {{ $data->content_theme == 'text-secondary' ? 'selected' : '' }} value="text-secondary">Gray</option>
                                        <option {{ $data->content_theme == 'text-dark' ? 'selected' : '' }} value="text-dark">Black</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_icon">Content Icon</label>
                                    <input type="text" class="form-control" id="content_icon" name="content_icon" value="{{ $data->content_icon }}" placeholder="Enter Content Icon" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" selected disabled>Select Status</option>
                                        <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                        <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/home" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- ===================================== ABOUT - PAGE ==================================== --}}

                    {{-- EDIT | ABOUT - RESUME BODY PAGE --}}
                    @case('Edit Resume Body')
                        <form action="/edit_content/about/body/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_title">Content Title</label>
                                            <input type="text" class="form-control" id="content_title" name="content_title"
                                                value="{{ $data->content_title }}" placeholder="Enter Content Title">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_category">Content Category</label>
                                            <select class="form-select" name="content_category" id="content_category" required>
                                                <option value="#" disabled {{ empty($data->content_category) ? 'selected' : '' }}>Select Category</option>
                                                <option value="A" {{ $data->content_category == 'A' ? 'selected' : '' }}>Skills and Proficiencies</option>
                                                <option value="B" {{ $data->content_category == 'B' ? 'selected' : '' }}>Work Experience</option>
                                                <option value="C" {{ $data->content_category == 'C' ? 'selected' : '' }}>Educational Background</option>
                                                <option value="D" {{ $data->content_category == 'D' ? 'selected' : '' }}>Project</option>
                                                <option value="E" {{ $data->content_category == 'E' ? 'selected' : '' }}>Affiliations</option>
                                                <option value="F" {{ $data->content_category == 'F' ? 'selected' : '' }}>Awards and Achievements</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="format_type">Format Type</label>
                                            <select class="form-select" name="format_type" id="format_type" required>
                                                <option value="#" disabled {{ empty($data->format_type) ? 'selected' : '' }}>Select Format</option>
                                                <option value="A" {{ $data->format_type == 'A' ? 'selected' : '' }}>Format A</option>
                                                <option value="B" {{ $data->format_type == 'B' ? 'selected' : '' }}>Format B</option>
                                                <option value="C" {{ $data->format_type == 'C' ? 'selected' : '' }}>Format C</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="from_month">From (Month)</label>
                                                    <select class="form-select" name="from_month" id="from_month" required>
                                                        <option value="#" disabled {{ empty($data->from_month) ? 'selected' : '' }}>Select Month</option>
                                                        <option value="Jan" {{ $data->from_month == 'Jan' ? 'selected' : '' }}>January</option>
                                                        <option value="Feb" {{ $data->from_month == 'Feb' ? 'selected' : '' }}>February</option>
                                                        <option value="Mar" {{ $data->from_month == 'Mar' ? 'selected' : '' }}>March</option>
                                                        <option value="Apr" {{ $data->from_month == 'Apr' ? 'selected' : '' }}>April</option>
                                                        <option value="May" {{ $data->from_month == 'May' ? 'selected' : '' }}>May</option>
                                                        <option value="Jun" {{ $data->from_month == 'Jun' ? 'selected' : '' }}>June</option>
                                                        <option value="July" {{ $data->from_month == 'July' ? 'selected' : '' }}>July</option>
                                                        <option value="Aug" {{ $data->from_month == 'Aug' ? 'selected' : '' }}>August</option>
                                                        <option value="Sept" {{ $data->from_month == 'Sept' ? 'selected' : '' }}>September</option>
                                                        <option value="Oct" {{ $data->from_month == 'Oct' ? 'selected' : '' }}>October</option>
                                                        <option value="Nov" {{ $data->from_month == 'Nov' ? 'selected' : '' }}>November</option>
                                                        <option value="Dec" {{ $data->from_month == 'Dec' ? 'selected' : '' }}>December</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="from_year">From (Year)</label>
                                                    <input type="number" class="form-control" id="from_year" name="from_year" min="1900" max="2999"
                                                        value="{{ $data->from_year }}" placeholder="Enter From (Year)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="to_month">To (Month)</label>
                                                    <select class="form-select" name="to_month" id="to_month" required>
                                                        <option value="#" disabled {{ empty($data->to_month) ? 'selected' : '' }}>Select Month</option>
                                                        <option value="Jan" {{ $data->to_month == 'Jan' ? 'selected' : '' }}>January</option>
                                                        <option value="Feb" {{ $data->to_month == 'Feb' ? 'selected' : '' }}>February</option>
                                                        <option value="Mar" {{ $data->to_month == 'Mar' ? 'selected' : '' }}>March</option>
                                                        <option value="Apr" {{ $data->to_month == 'Apr' ? 'selected' : '' }}>April</option>
                                                        <option value="May" {{ $data->to_month == 'May' ? 'selected' : '' }}>May</option>
                                                        <option value="Jun" {{ $data->to_month == 'Jun' ? 'selected' : '' }}>June</option>
                                                        <option value="July" {{ $data->to_month == 'July' ? 'selected' : '' }}>July</option>
                                                        <option value="Aug" {{ $data->to_month == 'Aug' ? 'selected' : '' }}>August</option>
                                                        <option value="Sept" {{ $data->to_month == 'Sept' ? 'selected' : '' }}>September</option>
                                                        <option value="Oct" {{ $data->to_month == 'Oct' ? 'selected' : '' }}>October</option>
                                                        <option value="Nov" {{ $data->to_month == 'Nov' ? 'selected' : '' }}>November</option>
                                                        <option value="Dec" {{ $data->to_month == 'Dec' ? 'selected' : '' }}>December</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="to_year">To (Year)</label>
                                                    <input type="number" class="form-control" id="to_year" name="to_year" min="1900" max="2999"
                                                        value="{{ $data->to_year }}" placeholder="Enter To (Year)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                            <select class="form-select" name="content_status" id="content_status" required>
                                                <option value="#" disabled {{ empty($data->content_status) ? 'selected' : '' }}>Select Status</option>
                                                <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_data">Content Data</label>
                                    <textarea class="form-control" name="content_data" id="content_data" style="min-height: 19.5vh;" required>{{ $data->content_data }}</textarea>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/about" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | ABOUT - HOBBIES & INTERESTS AND EDUCATIONAL BACKGROUND PAGE --}}
                    @case('Edit Hobbies & Interests')
                    @case('Edit Educational Background')
                        <form action="/edit_content/about/{{ $title == 'Edit Hobbies & Interests' ? 'hobbies-interests' : 'educational-background' }}/{{ $data->id }}" 
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="content_title">Content Title</label>
                                        <input type="text" class="form-control" id="content_title" name="content_title" value="{{ $data->content_title }}" placeholder="Enter Content Title" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                        <select class="form-select" name="content_status" id="content_status" required>
                                            <option value="#" disabled>Select Status</option>
                                            <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                            <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="content_data">Description</label>
                                        <textarea class="form-control" name="content_data" id="content_data" style="min-height: 42.5vh;" required>{{ $data->content_data }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold text-dark mb-2" for="file">Insert File</label>
                                            <div class="border rounded p-3 bg-light mb-3">
                                                <div class="row g-3 align-items-center">
                                                    <div class="col-md-8">
                                                        <div class="text-center">
                                                            @if($data->file_type == 'pdf' || $data->file_type == 'PDF')
                                                                <img src="/assets/img/public/default/pdf-default-img.png" class="img-fluid rounded shadow-sm" alt="PDF Preview">
                                                            @else
                                                                <img src="{{ $data->file_path }}" class="img-fluid rounded shadow-sm" alt="File Preview">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="alert alert-info mb-0 py-2" role="alert">
                                                            <small class="mb-0">
                                                                <strong>Current file:</br></strong> {{ basename($data->file_path) ?? 'No file' }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <input type="file" class="form-control border-2" id="file" name="file" placeholder="Insert File/Image">
                                            <small class="form-text text-muted mt-2 d-block">Upload a new file to replace the current one</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/about" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | ABOUT - AWARDS & CERTIFICATIONS --}}
                    @case('Edit Awards & Certifications')
                        <form action="/edit_content/about/awards-certifications/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" disabled>Select Status</option>
                                        <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                        <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark mb-2" for="file">Insert File</label>
                                    <div class="border rounded p-3 bg-light mb-3">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-6">
                                                <div class="text-center">
                                                    @if($data->file_type == 'pdf' || $data->file_type == 'PDF')
                                                        <img src="/assets/img/public/default/pdf-default-img.png" class="img-fluid rounded shadow-sm" alt="PDF Preview">
                                                    @else
                                                        <img src="{{ $data->file_path }}" class="img-fluid rounded shadow-sm" alt="File Preview">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="alert alert-info mb-0 py-2" role="alert">
                                                    <small class="mb-0">
                                                        <strong>Current file:</br></strong> {{ basename($data->file_path) ?? 'No file' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="file" class="form-control border-2" id="file" name="file" placeholder="Insert File/Image">
                                    <small class="form-text text-muted mt-2 d-block">Upload a new file to replace the current one</small>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/about" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- ==================================== PROJECT - PAGE =================================== --}}

                    {{-- EDIT | PROJECT - GRAPHIC DESIGN PAGE --}}
                    @case('Edit Graphic Design')
                        <form action="/edit_content/project/graphic-design/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="folder_type">Folder Type</label>
                                            <select class="form-select" name="folder_type" id="folder_type" required>
                                                <option value="#" selected disabled>Select Category</option>
                                                <option {{ $data->folder_type == 'folder-one' ? 'selected' : '' }} value="folder-one">SHS Projects</option>
                                                <option {{ $data->folder_type == 'folder-two' ? 'selected' : '' }} value="folder-two">College Projects</option>
                                                <option {{ $data->folder_type == 'folder-three' ? 'selected' : '' }} value="folder-three">ITPC Organization</option>
                                                <option {{ $data->folder_type == 'folder-four' ? 'selected' : '' }} value="folder-four">Freelance Projects</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                            <select class="form-select" name="content_status" id="content_status" required>
                                                <option value="#" disabled>Select Status</option>
                                                <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                                <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark mb-2" for="file">Insert File</label>
                                    <div class="border rounded p-3 bg-light mb-3">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <div class="text-center">
                                                    @if($data->file_type == 'pdf' || $data->file_type == 'PDF')
                                                        <img src="/assets/img/public/default/pdf-default-img.png" class="img-fluid rounded shadow-sm" alt="PDF Preview">
                                                    @else
                                                        <img src="{{ $data->file_path }}" class="img-fluid rounded shadow-sm" alt="File Preview">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="alert alert-info mb-0 py-2" role="alert">
                                                    <small class="mb-0">
                                                        <strong>Current file:</strong> {{ basename($data->file_path) ?? 'No file' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="file" class="form-control border-2" id="file" name="file" placeholder="Insert File/Image">
                                    <small class="form-text text-muted mt-2 d-block">Upload a new file to replace the current one</small>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/project" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | PROJECT - WEB DESIGN PAGE --}}
                    @case('Edit Web Design')
                        <form action="/edit_content/project/web-design/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="project_name">Project Name</label>
                                            <input type="text" class="form-control" id="project_name" name="project_name" value="{{ $data->project_name }}" placeholder="Enter Project Name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="project_url">Project URL</label>
                                            <input type="text" class="form-control" id="project_url" name="project_url" value="{{ $data->project_url }}" placeholder="Enter Project URL" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="project_type">Project Type</label>
                                            <input type="text" class="form-control" id="project_type" name="project_type" value="{{ $data->project_type }}" placeholder="Enter Project Type" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="date_modified">Date Modified</label>
                                            <input type="datetime-local" class="form-control" id="date_modified" name="date_modified" value="{{ $data->date_modified }}" placeholder="Enter Date Modified" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="file_size">File Size</label>
                                            <input type="text" class="form-control" id="file_size" name="file_size" value="{{ $data->file_size }}" placeholder="Enter File Size" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                            <select class="form-select" name="content_status" id="content_status" required>
                                                <option value="#" disabled {{ empty($data->content_status) ? 'selected' : '' }}>Select Status</option>
                                                <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/project" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | PROJECT - WEB DEVELOPMENT PAGE --}}
                    @case('Edit Web Development')
                        <form action="/edit_content/project/web-development/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="column">
                                            <div class="row-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="project_name">Project Name</label>
                                                    <input type="text" class="form-control" id="project_name" name="project_name" value="{{ $data->project_name }}" placeholder="Enter Project Name" required>
                                                </div>
                                            </div>
                                            <div class="row-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="project_url">Project URL</label>
                                                    <input type="text" class="form-control" id="project_url" name="project_url" value="{{ $data->project_url }}" placeholder="Enter Project URL" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="column">
                                            <div class="row-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="project_type">Project Type</label>
                                                    <input type="text" class="form-control" id="project_type" name="project_type" value="{{ $data->project_type }}" placeholder="Enter Project Type" required>
                                                </div>
                                            </div>
                                            <div class="row-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="file_size">File Size</label>
                                                    <input type="text" class="form-control" id="file_size" name="file_size" value="{{ $data->file_size }}" placeholder="Enter File Size" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="html_content">HTML</label>
                                                    <select class="form-select" name="html_content" id="html_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->html_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->html_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="css_content">CSS</label>
                                                    <select class="form-select" name="css_content" id="css_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->css_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->css_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="bootstrap_content">Bootstrap</label>
                                                    <select class="form-select" name="bootstrap_content" id="bootstrap_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->bootstrap_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->bootstrap_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="javascript_content">JavaScript</label>
                                                    <select class="form-select" name="javascript_content" id="javascript_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->javascript_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->javascript_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="api_content">API</label>
                                                    <select class="form-select" name="api_content" id="api_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->api_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->api_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="github_content">GitHub</label>
                                                    <select class="form-select" name="github_content" id="github_content" required>
                                                        <option value="#" selected disabled>Select Content</option>
                                                        <option value="1" {{ $data->github_content == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->github_content == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="database_detail">Database</label>
                                                    <div class="input-group">
                                                        <div class="input-group-text">
                                                            <input class="form-check-input mt-0" type="checkbox" {{ $data->database_detail == 'N/A' ? 'checked' : '' }} id="noneDatabase_detail">
                                                            <label class="form-check-label ms-2" for="noneDatabase_detail">N/A</label>
                                                        </div>
                                                        <select class="form-select" name="database_detail" id="database_detail">
                                                            <option value="#" selected disabled>Select Content</option>
                                                            <option value="Amazon DynamoDB" {{ $data->database_detail == 'Amazon DynamoDB' ? 'selected' : '' }}>Amazon DynamoDB</option>
                                                            <option value="Firebase" {{ $data->database_detail == 'Firebase' ? 'selected' : '' }}>Firebase</option>
                                                            <option value="MongoDB" {{ $data->database_detail == 'MongoDB' ? 'selected' : '' }}>MongoDB</option>
                                                            <option value="Microsoft SQL Server" {{ $data->database_detail == 'Microsoft SQL Server' ? 'selected' : '' }}>Microsoft SQL Server</option>
                                                            <option value="MySQL" {{ $data->database_detail == 'MySQL' ? 'selected' : '' }}>MySQL</option>
                                                            <option value="OracleDB" {{ $data->database_detail == 'OracleDB' ? 'selected' : '' }}>OracleDB</option>
                                                            <option value="PostgreSQL" {{ $data->database_detail == 'PostgreSQL' ? 'selected' : '' }}>PostgreSQL</option>
                                                            <option value="Redis" {{ $data->database_detail == 'Redis' ? 'selected' : '' }}>Redis</option>
                                                            <option value="SQL" {{ $data->database_detail == 'SQL' ? 'selected' : '' }}>SQL</option>
                                                            <option value="SQLite" {{ $data->database_detail == 'SQLite' ? 'selected' : '' }}>SQLite</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="framework_detail">Framework</label>
                                                    <div class="input-group">
                                                        <div class="input-group-text">
                                                            <input class="form-check-input mt-0" type="checkbox" {{ $data->framework_detail == 'N/A' ? 'checked' : '' }} id="noneFramework_detail">
                                                            <label class="form-check-label ms-2" for="noneFramework_detail">N/A</label>
                                                        </div>
                                                        <input type="text" class="form-control" id="framework_detail" name="framework_detail" value="{{ $data->framework_detail == 'N/A' ? '' : $data->framework_detail }}" placeholder="Enter Framework">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="interactive_detail">Static/Dynamic</label>
                                                    <select class="form-select" name="interactive_detail" id="interactive_detail" required>
                                                        <option value="#" selected disabled>Select Detail</option>
                                                        <option value="Static" {{ $data->interactive_detail == 'Static' ? 'selected' : '' }}>Static</option>
                                                        <option value="Dynamic" {{ $data->interactive_detail == 'Dynamic' ? 'selected' : '' }}>Dynamic</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="system_detail">System Type</label>
                                                    <input type="text" class="form-control" id="system_detail" name="system_detail" value="{{ $data->system_detail }}" placeholder="Enter System Type" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="mobile_detail">Mobile Responsive</label>
                                                    <select class="form-select" name="mobile_detail" id="mobile_detail" required>
                                                        <option value="#" selected disabled>Select Detail</option>
                                                        <option value="1" {{ $data->mobile_detail == '1' ? 'selected' : '' }}>Yes</option>
                                                        <option value="0" {{ $data->mobile_detail == '0' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold" for="date_modified">Date Modified</label>
                                                    <input type="datetime-local" class="form-control" id="date_modified" name="date_modified" value="{{ $data->date_modified }}" placeholder="Enter Date Modified" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" selected disabled>Select Status</option>
                                        <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                        <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/project" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break
                    
                    {{-- ==================================== CONTACT - PAGE =================================== --}}

                    {{-- EDIT | PROJECT - GRAPHIC DESIGN PAGE --}}
                    @case('Edit Contact Page')
                        <form action="/edit_content/contact/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-edit-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="contact_name">Contact Name</label>
                                            <input type="text" class="form-control" id="contact_name" name="contact_name" value="{{ $data->contact_name }}" placeholder="Enter Contact Name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="contact_url">Contact URL</label>
                                            <input type="text" class="form-control" id="contact_url" name="contact_url" value="{{ $data->contact_url }}" placeholder="Enter Contact URL" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                            <select class="form-select" name="content_status" id="content_status" required>
                                                <option value="#" selected disabled>Select Status</option>
                                                <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="contact_description">Description</label>
                                    <textarea class="form-control" name="contact_description" id="contact_description" style="min-height: 15vh;" required>{{ $data->contact_description }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark mb-2" for="file">Insert File</label>
                                    <div class="border rounded p-3 bg-light mb-3">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <div class="text-center">
                                                    @if($data->file_type == 'pdf' || $data->file_type == 'PDF')
                                                        <img src="/assets/img/public/default/pdf-default-img.png" class="img-fluid rounded shadow-sm" alt="PDF Preview">
                                                    @else
                                                        <img src="{{ $data->file_path }}" class="img-fluid rounded shadow-sm" alt="File Preview">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="alert alert-info mb-0 py-2" role="alert">
                                                    <small class="mb-0">
                                                        <strong>Current file:</strong> {{ basename($data->file_path) ?? 'No file' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="file" class="form-control border-2" id="file" name="file" placeholder="Insert File/Image">
                                    <small class="form-text text-muted mt-2 d-block">Upload a new file to replace the current one</small>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                                <a href="/admin/contact" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                <button type="submit" class="btn btn-dark">Save Changes</button>
                            </div>
                        </form>
                    @break
                @endswitch
            </div>
        </div>
    </div>
@endsection