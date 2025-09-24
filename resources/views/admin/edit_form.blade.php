@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">    
            <div class="card rounded shadow">
                @switch($active)

                    {{-- EDIT | HOME - HERO PAGE --}}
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

                    {{-- EDIT | HOME - HERO PAGE --}}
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
                @endswitch

                @switch($title)

                    {{-- EDIT | HOME - HERO PAGE --}}
                    @case('Edit Home Hero')
                        <form action="/edit_content/home/hero/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-custom pb-0 mb-0">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="applicant_name">Applicant Name</label>
                                    <input type="text" class="form-control" id="applicant_name" name="applicant_name" value="{{ $data->applicant_name }}" placeholder="Enter Applicant Name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="applicant_position">Applicant Position</label>
                                    <input type="text" class="form-control" id="applicant_position" name="applicant_position" value="{{ $data->applicant_position }}" placeholder="Enter Applicant Position" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_data">Description</label>
                                    <textarea class="form-control" name="content_data" id="content_data" style="min-height: 20vh;" required>{{ $data->content_data }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" selected disabled>Select Status</option>
                                        <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                        <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                    </select>
                                </div>

                                <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pe-0 pb-4">
                                    <a href="/admin/home" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                    <button type="submit" class="btn btn-dark">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | HOME - TECHNICAL SKILLS PAGE --}}
                    @case('Edit Home Technical Skills')
                        <form action="/edit_content/home/technical-skill/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-custom pb-0 mb-0">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="technical_skill">Technical Skill</label>
                                    <input type="text" class="form-control" id="technical_skill" name="technical_skill" value="{{ $data->technical_skill }}" placeholder="Enter Technical Skill" required>
                                </div>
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
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_icon">Content Icon</label>
                                    <input type="text" class="form-control" id="content_icon" name="content_icon" value="{{ $data->content_icon }}" placeholder="Enter Content Icon" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_data">Description</label>
                                    <textarea class="form-control" name="content_data" id="content_data" style="min-height: 20vh;" required>{{ $data->content_data }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex gap-2 justify-content-between align-items-center">
                                        <label class="form-label fw-semibold" for="proficiency_level">Proficiency Level</label>
                                        <span id="proficiency_indicator">{{ $data->proficiency_level }}%</span>
                                    </div>
                                    <input type="range" class="form-range" id="proficiency_level" name="proficiency_level" min="0" max="100" value="{{ $data->proficiency_level }}" required oninput="document.getElementById('proficiency_indicator').innerText = this.value + '%'">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" selected disabled>Select Status</option>
                                        <option {{ $data->content_status == 'hidden' ? 'selected' : '' }} value="hidden">Hidden</option>
                                        <option {{ $data->content_status == 'published' ? 'selected' : '' }} value="published">Published</option>
                                    </select>
                                </div>

                                <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pe-0 pb-4">
                                    <a href="/admin/home" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                    <button type="submit" class="btn btn-dark">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | ABOUT - RESUME HEADER PAGE --}}
                    @case('Edit Resume Header')
                        <form action="/edit_content/about/header/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-custom pb-0 mb-0">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_category">Content Category</label>
                                    <select class="form-select" name="content_category" id="content_category" required>
                                        <option value="#" disabled {{ empty($data->content_category) ? 'selected' : '' }}>Select Category</option>
                                        <option value="A" {{ $data->content_category == 'A' ? 'selected' : '' }}>Applicant Name</option>
                                        <option value="B" {{ $data->content_category == 'B' ? 'selected' : '' }}>Email Address</option>
                                        <option value="C" {{ $data->content_category == 'C' ? 'selected' : '' }}>Phone Number</option>
                                        <option value="D" {{ $data->content_category == 'D' ? 'selected' : '' }}>LinkedIn</option>
                                        <option value="E" {{ $data->content_category == 'E' ? 'selected' : '' }}>GitHub</option>
                                        <option value="F" {{ $data->content_category == 'F' ? 'selected' : '' }}>Objective</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_title">Content Title</label>
                                    <input type="text" class="form-control" id="content_title" name="content_title"
                                        value="{{ $data->content_title }}" placeholder="Enter Content Title">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_url">URL Link</label>
                                    <input type="text" class="form-control" id="content_url" name="content_url"
                                        value="{{ $data->content_url }}" placeholder="Enter URL Link">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" disabled {{ empty($data->content_status) ? 'selected' : '' }}>Select Status</option>
                                        <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                        <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                </div>

                                <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pe-0 pb-4">
                                    <a href="/admin/about" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                    <button type="submit" class="btn btn-dark">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    @break

                    {{-- EDIT | ABOUT - RESUME BODY PAGE --}}
                    @case('Edit Resume Body')
                        <form action="/edit_content/about/body/{{ $data->id }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body card-body-custom pb-0 mb-0">
                                <div class="row g-3">
                                    <div class="col-md-6">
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
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                            <select class="form-select" name="content_status" id="content_status" required>
                                                <option value="#" disabled {{ empty($data->content_status) ? 'selected' : '' }}>Select Status</option>
                                                <option value="hidden" {{ $data->content_status == 'hidden' ? 'selected' : '' }}>Hidden</option>
                                                <option value="published" {{ $data->content_status == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="content_title">Content Title</label>
                                            <input type="text" class="form-control" id="content_title" name="content_title"
                                                value="{{ $data->content_title }}" placeholder="Enter Content Title">
                                        </div>
                                    </div>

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
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="from_year">From (Year)</label>
                                            <input type="number" class="form-control" id="from_year" name="from_year" min="1900" max="2999"
                                                value="{{ $data->from_year }}" placeholder="Enter From (Year)">
                                        </div>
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
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold" for="to_year">To (Year)</label>
                                            <input type="number" class="form-control" id="to_year" name="to_year" min="1900" max="2999"
                                                value="{{ $data->to_year }}" placeholder="Enter To (Year)">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_data">Content Data</label>
                                    <textarea class="form-control" name="content_data" id="content_data" required>{{ $data->content_data }}</textarea>
                                </div>

                                <div class="card-footer bg-transparent border-0 d-flex justify-content-end gap-2 pe-0 pb-4">
                                    <a href="/admin/about" class="btn btn-secondary" data-bs-dismiss="card">Close</a>
                                    <button type="submit" class="btn btn-dark">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    @break
                @endswitch
            </div>
        </div>
    </div>
@endsection