@extends('layout_private.front')

@section('main_admin')

    <!-- ============================================== FILTER | DROPDOWN SECTION ============================================== -->

    <div class="d-flex gap-2 align-items-center justify-content-between">
        <select id="filter-section" class="form-select mb-4">
            <option value="section-resume-header" selected>Resume Header</option>
            <option value="section-resume-body">Resume Body</option>
            <option value="section-hobbies-interests">Hobbies & Interests</option>
            <option value="section-educational-background">Educational Background</option>
            <option value="section-awards-certifications">Awards & Certifications</option>
        </select>
        <select id="filter-status" class="form-select mb-4">
            <option value="#" selected>All Status</option>
            <option value="hidden">Hidden</option>
            <option value="published">Published</option>
        </select>
    </div>

    <!-- ============================================ ABOUT | RESUME HEADER SECTION ============================================ -->

    <div id="section-resume-header" class="row">
        <div class="col-12">
            <div class="card round shadow">
                <form action="/edit_content/about/header/1" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-header rounded-top bg-dark text-light ps-4 py-3 pb-2">
                        <div class="d-flex justify-content-between">
                            <h6 class="h3 fw-bold">Resume Header</h6>
                            <button type="submit" class="btn btn-light mb-2">
                                <i class="bi bi-arrow-repeat"></i>
                                <span class="ms-2 d-none d-sm-inline">Update Page</span>
                            </button>
                        </div>
                    </div>
                    @foreach($resume_header as $item)
                        <div class="card-body card-body-custom">
                            <div class="row mb-1">
                                <div class="col-md-6 mb-2">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <label class="form-label fw-bold fs-6 pt-2"><i class="bi bi-person-fill me-2"></i>Applicant Information</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row">
                                                <div class="col-12 col-md-6 w-100">
                                                    <label class="form-label fw-semibold" for="applicant_name"><i class="bi bi-caret-right-fill me-2"></i>Applicant Name</label>
                                                    <input type="text" class="form-control" id="applicant_name" name="applicant_name" value="{{ $item->applicant_name }}" placeholder="Enter Applicant Name" required>

                                                    <label class="form-label fw-semibold mt-2" for="applicant_objective"><i class="bi bi-paperclip me-2"></i>Applicant Objective</label>
                                                    <textarea class="form-control" id="applicant_objective" name="applicant_objective"
                                                        style="min-height: 190px;" required>{{ $item->applicant_objective }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <label class="form-label fw-bold fs-6 pt-2"><i class="bi bi-geo-alt-fill me-2"></i>Applicant Location</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row">
                                                <div class="col-12 col-md-6 w-100">
                                                    <label class="form-label fw-semibold" for="location_url"><i class="bi bi-caret-right-fill me-2"></i>Location URL (Google Maps)</label>
                                                    <input type="text" class="form-control" id="location_url" name="location_url" value="{{ $item->location_url }}" placeholder="Enter Location URL" required>

                                                    <label class="form-label fw-semibold mt-2" for="location_embed"><i class="bi bi-code-slash me-2"></i>Embed URL (Google Maps)</label>
                                                    <input type="text" class="form-control" id="location_embed" name="location_embed" value="{{ $item->location_embed }}" placeholder="Enter Embedded URL" required>

                                                    <label class="form-label fw-semibold mt-2" for="location_description"><i class="bi bi-paperclip me-2"></i>Location Description</label>
                                                    <textarea class="form-control" id="location_description" name="location_description"
                                                        style="min-height: 112px;" required>{{ $item->location_description }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mt-2">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <input type="checkbox" class="form-check-input me-3" id="disable_slot_one" style="width: 20px; height: 20px; cursor: pointer;">
                                            <label for="disable_slot_one" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot One</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="content_type_one"><i class="bi bi-funnel me-2"></i>Format Type</label>
                                                    <select class="form-select" name="content_type_one" id="content_type_one">
                                                        <option value="#" selected disabled>Select Category</option>
                                                        <option {{ $item->content_type_one == 'category-mail' ? 'selected' : '' }} value="category-mail">Mail</option>
                                                        <option {{ $item->content_type_one == 'category-phone' ? 'selected' : '' }} value="category-phone">Phone</option>
                                                        <option {{ $item->content_type_one == 'category-url' ? 'selected' : '' }} value="category-url">URL</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="icon_slot_one"><i class="bi bi-image me-2"></i>Icon</label>
                                                    <input type="text" class="form-control" id="icon_slot_one" name="icon_slot_one" value="{{ $item->icon_slot_one }}" placeholder="Enter Icon">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="title_slot_one"><i class="bi bi-info-circle me-2"></i>Title</label>
                                                    <input type="text" class="form-control" id="title_slot_one" name="title_slot_one" value="{{ $item->title_slot_one }}" placeholder="Enter Title">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="url_slot_one"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                    <input type="text" class="form-control" id="url_slot_one" name="url_slot_one" value="{{ $item->url_slot_one }}" placeholder="Enter URL">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <input type="checkbox" class="form-check-input me-3" id="disable_slot_two" style="width: 20px; height: 20px; cursor: pointer;">
                                            <label for="disable_slot_two" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot Two</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="content_type_two"><i class="bi bi-funnel me-2"></i>Format Type</label>
                                                    <select class="form-select" name="content_type_two" id="content_type_two">
                                                        <option value="#" selected disabled>Select Category</option>
                                                        <option {{ $item->content_type_two == 'category-mail' ? 'selected' : '' }} value="category-mail">Mail</option>
                                                        <option {{ $item->content_type_two == 'category-phone' ? 'selected' : '' }} value="category-phone">Phone</option>
                                                        <option {{ $item->content_type_two == 'category-url' ? 'selected' : '' }} value="category-url">URL</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="icon_slot_two"><i class="bi bi-image me-2"></i>Icon</label>
                                                    <input type="text" class="form-control" id="icon_slot_two" name="icon_slot_two" value="{{ $item->icon_slot_two }}" placeholder="Enter Icon">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="title_slot_two"><i class="bi bi-info-circle me-2"></i>Title</label>
                                                    <input type="text" class="form-control" id="title_slot_two" name="title_slot_two" value="{{ $item->title_slot_two }}" placeholder="Enter Title">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="url_slot_two"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                    <input type="text" class="form-control" id="url_slot_two" name="url_slot_two" value="{{ $item->url_slot_two }}" placeholder="Enter URL">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <input type="checkbox" class="form-check-input me-3" id="disable_slot_three" style="width: 20px; height: 20px; cursor: pointer;">
                                            <label for="disable_slot_three" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot Three</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="content_type_three"><i class="bi bi-funnel me-2"></i>Format Type</label>
                                                    <select class="form-select" name="content_type_three" id="content_type_three">
                                                        <option value="#" selected disabled>Select Category</option>
                                                        <option {{ $item->content_type_three == 'category-mail' ? 'selected' : '' }} value="category-mail">Mail</option>
                                                        <option {{ $item->content_type_three == 'category-phone' ? 'selected' : '' }} value="category-phone">Phone</option>
                                                        <option {{ $item->content_type_three == 'category-url' ? 'selected' : '' }} value="category-url">URL</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="icon_slot_three"><i class="bi bi-image me-2"></i>Icon</label>
                                                    <input type="text" class="form-control" id="icon_slot_three" name="icon_slot_three" value="{{ $item->icon_slot_three }}" placeholder="Enter Icon">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="title_slot_three"><i class="bi bi-info-circle me-2"></i>Title</label>
                                                    <input type="text" class="form-control" id="title_slot_three" name="title_slot_three" value="{{ $item->title_slot_three }}" placeholder="Enter Title">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="url_slot_three"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                    <input type="text" class="form-control" id="url_slot_three" name="url_slot_three" value="{{ $item->url_slot_three }}" placeholder="Enter URL">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="card">
                                        <div class="card-header bg-dark text-white d-flex align-items-center">
                                            <input type="checkbox" class="form-check-input me-3" id="disable_slot_four" style="width: 20px; height: 20px; cursor: pointer;">
                                            <label for="disable_slot_four" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot Four</label>
                                        </div>
                                        <div class="card-body shadow-sm">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="content_type_four"><i class="bi bi-funnel me-2"></i>Format Type</label>
                                                    <select class="form-select" name="content_type_four" id="content_type_four">
                                                        <option value="#" selected disabled>Select Category</option>
                                                        <option {{ $item->content_type_four == 'category-mail' ? 'selected' : '' }} value="category-mail">Mail</option>
                                                        <option {{ $item->content_type_four == 'category-phone' ? 'selected' : '' }} value="category-phone">Phone</option>
                                                        <option {{ $item->content_type_four == 'category-url' ? 'selected' : '' }} value="category-url">URL</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label class="form-label fw-semibold" for="icon_slot_four"><i class="bi bi-image me-2"></i>Icon</label>
                                                    <input type="text" class="form-control" id="icon_slot_four" name="icon_slot_four" value="{{ $item->icon_slot_four }}" placeholder="Enter Icon">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="title_slot_four"><i class="bi bi-info-circle me-2"></i>Title</label>
                                                    <input type="text" class="form-control" id="title_slot_four" name="title_slot_four" value="{{ $item->title_slot_four }}" placeholder="Enter Title">
                                                </div>
                                                <div class="col-12 col-md-6 mt-3 mt-md-2">
                                                    <label class="form-label fw-semibold" for="url_slot_four"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                    <input type="text" class="form-control" id="url_slot_four" name="url_slot_four" value="{{ $item->url_slot_four }}" placeholder="Enter URL">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </form>
            </div>
        </div>
    </div>

    <script>
        function initSlot(slot, formatVal, iconVal, titleVal, urlVal) {
            const checkbox = document.getElementById(`disable_slot_${slot}`);

            const formatInput = document.getElementById(`content_type_${slot}`);
            const iconInput = document.getElementById(`icon_slot_${slot}`);
            const titleInput = document.getElementById(`title_slot_${slot}`);
            const urlInput = document.getElementById(`url_slot_${slot}`);

            // Initial state
            if (iconInput.value && urlInput.value) {
                checkbox.checked = true;

                formatInput.style.pointerEvents = "auto";
                iconInput.readOnly = false;
                titleInput.readOnly = false;
                urlInput.readOnly = false;

                formatInput.required = true;
                iconInput.required = true;
                titleInput.required = true;
                urlInput.required = true;
            } else {
                checkbox.checked = false;

                formatInput.value = '#';
                iconInput.value = '';
                titleInput.value = '';
                urlInput.value = '';

                formatInput.style.pointerEvents = "none";
                iconInput.readOnly = true;
                titleInput.readOnly = true;
                urlInput.readOnly = true;

                formatInput.required = false;
                iconInput.required = false;
                titleInput.required = false;
                urlInput.required = false;
            }

            // Toggle event
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    formatInput.style.pointerEvents = "auto";
                    iconInput.readOnly = false;
                    titleInput.readOnly = false;
                    urlInput.readOnly = false;

                    formatInput.required = true;
                    iconInput.required = true;
                    titleInput.required = true;
                    urlInput.required = true;

                    formatInput.value = formatVal;
                    iconInput.value = iconVal;
                    titleInput.value = titleVal;
                    urlInput.value = urlVal;
                } else {
                    formatInput.value = '#';
                    iconInput.value = '';
                    titleInput.value = '';
                    urlInput.value = '';

                    formatInput.style.pointerEvents = "none";
                    iconInput.readOnly = true;
                    titleInput.readOnly = true;
                    urlInput.readOnly = true;

                    formatInput.required = false;
                    iconInput.required = false;
                    titleInput.required = false;
                    urlInput.required = false;
                }
            });
        }

        // Initialize all slots
        initSlot("one", 
            "{{ $item->content_type_one }}",
            "{{ $item->icon_slot_one }}",
            "{{ $item->title_slot_one }}",
            "{{ $item->url_slot_one }}");
        initSlot("two",
            "{{ $item->content_type_two }}",
            "{{ $item->icon_slot_two }}",
            "{{ $item->title_slot_two }}",
            "{{ $item->url_slot_two }}");
        initSlot("three",
            "{{ $item->content_type_three }}",
            "{{ $item->icon_slot_three }}",
            "{{ $item->title_slot_three }}",
            "{{ $item->url_slot_three }}");
        initSlot("four",
            "{{ $item->content_type_four }}",
            "{{ $item->icon_slot_four }}",
            "{{ $item->title_slot_four }}",
            "{{ $item->url_slot_four }}");
    </script>

    <!-- ============================================= ABOUT | RESUME BODY SECTION ============================================= -->

    <div id="section-resume-body" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Resume Body</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#resumeBodyAddModal">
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
                                    <th scope="col">Category</th>
                                    <th scope="col">Format</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">From (Month)</th>
                                    <th scope="col">From (Year)</th>
                                    <th scope="col">To (Month)</th>
                                    <th scope="col">To (Year)</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resume_body as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>
                                                @switch($item->content_category)
                                                    @case('A')
                                                        Skills and Proficiencies
                                                        @break
                                                    @case('B')
                                                        Work Experience
                                                        @break
                                                    @case('C')
                                                        Educational Background
                                                        @break
                                                    @case('D')
                                                        Project
                                                        @break
                                                    @case('E')
                                                        Affiliations
                                                        @break
                                                    @case('F')
                                                        Awards and Achievements
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>{{ $item->format_type }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_title }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_data }}</td>
                                            <td>{{ $item->from_month }}</td>
                                            <td>{{ $item->from_year }}</td>
                                            <td>{{ $item->to_month }}</td>
                                            <td>{{ $item->to_year }}</td>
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
                                                    <a href="/admin/about/body/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/about/body/{{ $item->id }}" method="POST">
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

    <!-- ADD NEW RESUME BODY | MODAL -->
    <div class="modal fade" id="resumeBodyAddModal" tabindex="-1" aria-labelledby="resumeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/about/body" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="resumeBodyAddModalLabel">Add Resume Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_category">Content Category</label>
                                    <select class="form-select" name="content_category" id="content_category" required>
                                        <option value="#" selected disabled>Select Category</option>
                                        <option value="A">Skills and Proficiencies</option>
                                        <option value="B">Work Experience</option>
                                        <option value="C">Educational Background</option>
                                        <option value="D">Project</option>
                                        <option value="E">Affiliations</option>
                                        <option value="F">Awards and Achievements</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="format_type">Format Type</label>
                                    <select class="form-select" name="format_type" id="format_type" required>
                                        <option value="#" selected disabled>Select Format</option>
                                        <option value="A">Format A</option>
                                        <option value="B">Format B</option>
                                        <option value="C">Format C</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_status">Content Status</label>
                                    <select class="form-select" name="content_status" id="content_status" required>
                                        <option value="#" selected disabled>Select Status</option>
                                        <option value="hidden">Hidden</option>
                                        <option value="published">Published</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="content_title">Content Title</label>
                                    <input type="text" class="form-control" id="content_title" name="content_title" placeholder="Enter Content Title">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="from_month">From (Month)</label>
                                    <select class="form-select" name="from_month" id="from_month">
                                        <option value="#" selected disabled>Select Month</option>
                                        <option value="Jan">January</option>
                                        <option value="Feb">February</option>
                                        <option value="Mar">March</option>
                                        <option value="Apr">April</option>

                                        <option value="May">May</option>
                                        <option value="Jun">June</option>
                                        <option value="July">July</option>
                                        <option value="Aug">August</option>

                                        <option value="Sept">September</option>
                                        <option value="Oct">October</option>
                                        <option value="Nov">November</option>
                                        <option value="Dec">December</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="from_year">From (Year)</label>
                                    <input type="number" class="form-control" id="from_year" name="from_year" min="1900" max="2999" placeholder="Enter From (Year)">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="to_month">To (Month)</label>
                                    <select class="form-select" name="to_month" id="to_month">
                                        <option value="#" selected disabled>Select Month</option>
                                        <option value="Jan">January</option>
                                        <option value="Feb">February</option>
                                        <option value="Mar">March</option>
                                        <option value="Apr">April</option>

                                        <option value="May">May</option>
                                        <option value="Jun">June</option>
                                        <option value="July">July</option>
                                        <option value="Aug">August</option>

                                        <option value="Sept">September</option>
                                        <option value="Oct">October</option>
                                        <option value="Nov">November</option>
                                        <option value="Dec">December</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="to_year">To (Year)</label>
                                    <input type="number" class="form-control" id="to_year" name="to_year" min="1900" max="2999" placeholder="Enter To (Year)">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_data">Content Data</label>
                            <textarea class="form-control" name="content_data" id="content_data" required></textarea>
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

    <!-- ========================================= ABOUT | HOBBIES & INTERESTS SECTION ========================================= -->

    <div id="section-hobbies-interests" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Hobbies & Interests</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#aboutHobbiesInterestsAddModal">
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
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">File Name</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hobbies_interests as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td class="text-ellipsis-custom">{{ $item->content_title }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_data }}</td>
                                            <td>{{ $item->complete_file_name }}</td>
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
                                                    <a href="/admin/about/hobbies-interests/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/about/hobbies-interests/{{ $item->id }}" method="POST">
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

    <!-- ADD NEW HOBBIES AND INTERESTS | MODAL -->
    <div class="modal fade" id="aboutHobbiesInterestsAddModal" tabindex="-1" aria-labelledby="aboutHobbiesInterestsAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/about/hobbies-interests" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="aboutHobbiesInterestsAddModalLabel">Add New Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_title">Content Title</label>
                            <input type="text" class="form-control" id="content_title" name="content_title" placeholder="Enter Content Title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_data">Description</label>
                            <textarea class="form-control" name="content_data" id="content_data" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="file">Insert File</label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="Insert File/Image" required>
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

    <!-- ======================================== ABOUT | EDUCATIONAL BACKGROUND SECTION ======================================= -->

    <div id="section-educational-background" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Educational Background</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#aboutEducationalBackgroundAddModal">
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
                                    <th scope="col">Name</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">File Name</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($educational_background as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td class="text-ellipsis-custom">{{ $item->content_title }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_data }}</td>
                                            <td>{{ $item->complete_file_name }}</td>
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
                                                    <a href="/admin/about/educational-background/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/about/educational-background/{{ $item->id }}" method="POST">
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

    <!-- ADD NEW EDUCATIONAL BACKGROUND | MODAL -->
    <div class="modal fade" id="aboutEducationalBackgroundAddModal" tabindex="-1" aria-labelledby="aboutEducationalBackgroundAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/about/educational-background" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="aboutEducationalBackgroundAddModalLabel">Add New Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_title">Content Title</label>
                            <input type="text" class="form-control" id="content_title" name="content_title" placeholder="Enter Content Title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_data">Description</label>
                            <textarea class="form-control" name="content_data" id="content_data" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="file">Insert File</label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="Insert File/Image" required>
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

    <!-- ======================================= ABOUT | AWARDS & CERTIFICATIONS SECTION ======================================= -->

    <div id="section-awards-certifications" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Awards & Certifications</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#aboutAwardsCertificationsAddModal">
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
                                    <th scope="col">File Name</th>
                                    <th scope="col">File Type</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($awards_certifications as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->complete_file_name }}</td>
                                            <td>
                                                <span class="text-uppercase">
                                                        {{ $item->file_type }}
                                                </span>
                                                @if($item->file_type == 'pdf' || $item->file_type == 'PDF')
                                                    Document
                                                @else
                                                    Image
                                                @endif
                                            </td>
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
                                                    <a href="/admin/about/awards-certifications/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/about/awards-certifications/{{ $item->id }}" method="POST">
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

    <!-- ADD NEW AWARDS & CERTIFICATIONS | MODAL -->
    <div class="modal fade" id="aboutAwardsCertificationsAddModal" tabindex="-1" aria-labelledby="aboutAwardsCertificationsAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/about/awards-certifications" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="aboutAwardsCertificationsAddModalLabel">Add New Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="file">Insert File</label>
                            <input type="file" class="form-control" id="file" name="file" placeholder="Insert File/Image" required>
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