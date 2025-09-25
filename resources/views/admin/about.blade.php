@extends('layout_private.front')

@section('main_admin')

    <!-- ============================================== FILTER | DROPDOWN SECTION ============================================== -->

    <div class="d-flex gap-2 align-items-center justify-content-between">
        <select id="filter-section" class="form-select mb-4">
            <option value="section-resume-header" selected>Resume Header</option>
            <option value="section-resume-body">Resume Body</option>
        </select>
        <select id="filter-status" class="form-select mb-4">
            <option value="#" selected>All Status</option>
            <option value="hidden">Hidden</option>
            <option value="published">Published</option>
        </select>
    </div>

    <!-- =============================================== RESUME | HEADER SECTION =============================================== -->

    <div id="section-resume-header" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Resume Header</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#resumeHeaderAddModal">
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
                                    <th scope="col">Title</th>
                                    <th scope="col">Url</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resume_header as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>
                                                @switch($item->content_category)
                                                    @case('A')
                                                        Applicant Name
                                                        @break
                                                    @case('B')
                                                        Email Address
                                                        @break
                                                    @case('C')
                                                        Phone Number
                                                        @break
                                                    @case('D')
                                                        LinkedIn
                                                        @break
                                                    @case('E')
                                                        GitHub
                                                        @break
                                                    @case('F')
                                                        Objective
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>{{ $item->content_title }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_url }}</td>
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
                                                    <a href="/admin/about/header/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/about/header/{{ $item->id }}" method="POST">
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

    <!-- Add New Resume Header | Modal -->
    <div class="modal fade" id="resumeHeaderAddModal" tabindex="-1" aria-labelledby="resumeHeaderAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/about/header" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="resumeHeaderAddModalLabel">Add Resume Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_category">Content Category</label>
                            <select class="form-select" name="content_category" id="content_category" required>
                                <option value="#" selected disabled>Select Category</option>
                                <option value="A">Applicant Name</option>
                                <option value="B">Email Address</option>
                                <option value="C">Phone Number</option>
                                <option value="D">LinkedIn</option>
                                <option value="E">GitHub</option>
                                <option value="F">Objective</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_title_one">Content Title</label>
                            <input type="text" class="form-control" id="content_title_one" name="content_title" placeholder="Enter Content Title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_url">URL Link</label>
                            <input type="text" class="form-control" id="content_url" name="content_url" placeholder="Enter URL Link">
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

    <!-- ================================================ RESUME | BODY SECTION ================================================ -->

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

    <!-- Add New Resume Body | Modal -->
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
@endsection