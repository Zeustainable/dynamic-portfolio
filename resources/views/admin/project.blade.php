@extends('layout_private.front')

@section('main_admin')

    <!-- ============================================== FILTER | DROPDOWN SECTION ============================================== -->

    <div class="d-flex gap-2 align-items-center justify-content-between">
        <select id="filter-section" class="form-select mb-4">
            <option value="section-graphic-design" selected>Graphic Design</option>
            <option value="section-web-design">Web Design</option>
            <option value="section-web-development">Web Development</option>
        </select>
        <select id="filter-status" class="form-select mb-4">
            <option value="#" selected>All Status</option>
            <option value="hidden">Hidden</option>
            <option value="published">Published</option>
        </select>
    </div>

    <!-- ========================================== PROJECT | GRAPHIC DESIGN SECTION =========================================== -->

    <div id="section-graphic-design" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Graphic Design</h6>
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
                                    <th scope="col">Contact Name</th>
                                    <th scope="col">Contact Description</th>
                                    <th scope="col">Contact Link</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>LinkedIn</td>
                                    <td class="text-ellipsis-custom">Connect with me on LinkedIn to explore my professional background, achievements, experience, and ongoing career goals.</td>
                                    <td class="text-ellipsis-custom">https://www.linkedin.com/in/rod-dominic-satsatin/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Jobs180</td>
                                    <td class="text-ellipsis-custom">View my Jobs180 profile to access my resume, qualifications, work history, and professional contact information.</td>
                                    <td class="text-ellipsis-custom">https://rod-dominic-satsatin.jobs180.com/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>GitHub</td>
                                    <td class="text-ellipsis-custom">Browse my GitHub portfolio to see source code, development projects, collaborative work, and contributions to open repositories.</td>
                                    <td class="text-ellipsis-custom">https://github.com/Zeustainable</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">4</th>
                                    <td>Facebook</td>
                                    <td class="text-ellipsis-custom">Follow my Facebook account for updates, insights, and occasional posts related to both personal and professional interests.</td>
                                    <td class="text-ellipsis-custom">https://www.facebook.com/rdominics/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">5</th>
                                    <td>Telegram</td>
                                    <td class="text-ellipsis-custom">Reach out via Telegram for direct communication, project discussions, urgent messages, or other professional correspondence anytime.</td>
                                    <td class="text-ellipsis-custom">09763675138</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">6</th>
                                    <td>Viber</td>
                                    <td class="text-ellipsis-custom">Contact me on Viber for timely responses, quick coordination, and professional conversations in a secure environment.</td>
                                    <td class="text-ellipsis-custom">09763675138</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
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
                            <input type="text" class="form-control" id="content_title_one" name="content_title" placeholder="Enter Content Title" require>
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

    <!-- ============================================ PROJECT | WEB DESIGN SECTION ============================================= -->

    <div id="section-web-design" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Web Design</h6>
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
                                    <th scope="col">Contact Name</th>
                                    <th scope="col">Contact Description</th>
                                    <th scope="col">Contact Link</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>LinkedIn</td>
                                    <td class="text-ellipsis-custom">Connect with me on LinkedIn to explore my professional background, achievements, experience, and ongoing career goals.</td>
                                    <td class="text-ellipsis-custom">https://www.linkedin.com/in/rod-dominic-satsatin/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Jobs180</td>
                                    <td class="text-ellipsis-custom">View my Jobs180 profile to access my resume, qualifications, work history, and professional contact information.</td>
                                    <td class="text-ellipsis-custom">https://rod-dominic-satsatin.jobs180.com/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>GitHub</td>
                                    <td class="text-ellipsis-custom">Browse my GitHub portfolio to see source code, development projects, collaborative work, and contributions to open repositories.</td>
                                    <td class="text-ellipsis-custom">https://github.com/Zeustainable</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">4</th>
                                    <td>Facebook</td>
                                    <td class="text-ellipsis-custom">Follow my Facebook account for updates, insights, and occasional posts related to both personal and professional interests.</td>
                                    <td class="text-ellipsis-custom">https://www.facebook.com/rdominics/</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">5</th>
                                    <td>Telegram</td>
                                    <td class="text-ellipsis-custom">Reach out via Telegram for direct communication, project discussions, urgent messages, or other professional correspondence anytime.</td>
                                    <td class="text-ellipsis-custom">09763675138</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">6</th>
                                    <td>Viber</td>
                                    <td class="text-ellipsis-custom">Contact me on Viber for timely responses, quick coordination, and professional conversations in a secure environment.</td>
                                    <td class="text-ellipsis-custom">09763675138</td>
                                    <td>
                                        <span class="badge bg-success p-2 px-3 shadow-sm">
                                            Published <i class="bi bi-check-circle-fill ms-2"></i>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <a href="#" class="btn bg-warning p-2 rounded"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn text-white bg-danger p-2 rounded"><i class="bi bi-trash-fill"></i></button>
                                        </div>
                                    </td>
                                </tr>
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

    <!-- ========================================== PROJECT | WEB DEVELOPMENT SECTION ========================================== -->

    <div id="section-web-development" class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Web Development</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#projectDevelopmentAddModal">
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
                                    <th scope="col">Project Name</th>
                                    <th scope="col">Project URL</th>
                                    <th scope="col">Date Modified</th>
                                    <th scope="col">Project Type</th>
                                    <th scope="col">File Size</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($web_development as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->project_name }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->project_url }}</td>
                                            <td>{{ $item->date_modified }}</td>
                                            <td>{{ $item->project_type }}</td>
                                            <td>{{ $item->file_size }}</td>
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
                                                    <a href="/admin/project/web-development/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/project/web-development/{{ $item->id }}" method="POST">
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

    <!-- Add New Project - Web Development | Modal -->
    <div class="modal fade" id="projectDevelopmentAddModal" tabindex="-1" aria-labelledby="projectDevelopmentAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/project/web-development" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="projectDevelopmentAddModalLabel">Add Project Content</h1>
                    </div>
                    <div class="modal-body modal-body-custom pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="project_name">Project Name</label>
                            <input type="text" class="form-control" id="project_name" name="project_name" placeholder="Enter Project Name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="project_url">Project URL</label>
                            <input type="text" class="form-control" id="project_url" name="project_url" placeholder="Enter Project URL" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="date_modified">Date Modified</label>
                            <input type="datetime-local" class="form-control" id="date_modified" name="date_modified" placeholder="Enter Date Modified" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="project_type">Project Type</label>
                            <input type="text" class="form-control" id="project_type" name="project_type" placeholder="Enter Project Type" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="file_size">File Size</label>
                            <input type="text" class="form-control" id="file_size" name="file_size" placeholder="Enter File Size" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="html_content">HTML</label>
                                    <select class="form-select" name="html_content" id="html_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="css_content">CSS</label>
                                    <select class="form-select" name="css_content" id="css_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="bootstrap_content">Bootstrap</label>
                                    <select class="form-select" name="bootstrap_content" id="bootstrap_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="javascript_content">JavaScript</label>
                                    <select class="form-select" name="javascript_content" id="javascript_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="api_content">API</label>
                                    <select class="form-select" name="api_content" id="api_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="github_content">GitHub</label>
                                    <select class="form-select" name="github_content" id="github_content" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="database_detail">Database</label>
                                    <select class="form-select" name="database_detail" id="database_detail" required>
                                        <option value="#" selected disabled>Select Content</option>
                                        <option value="N/A">N/A</option>
                                        <option value="Amazon DynamoDB">Amazon DynamoDB</option>
                                        <option value="Firebase">Firebase</option>
                                        <option value="MongoDB">MongoDB</option>
                                        <option value="Microsoft SQL Server">Microsoft SQL Server</option>
                                        <option value="MySQL">MySQL</option>
                                        <option value="OracleDB">OracleDB</option>
                                        <option value="PostgreSQL">PostgreSQL</option>
                                        <option value="Redis">Redis</option>
                                        <option value="SQL">SQL</option>
                                        <option value="SQLite">SQLite</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="mobile_detail">Mobile Responsive</label>
                                    <select class="form-select" name="mobile_detail" id="mobile_detail" required>
                                        <option value="#" selected disabled>Select Detail</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="interactive_detail">Static/Dynamic</label>
                                    <select class="form-select" name="interactive_detail" id="interactive_detail" required>
                                        <option value="#" selected disabled>Select Detail</option>
                                        <option value="Static">Static</option>
                                        <option value="Dynamic">Dynamic</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="system_detail">System Type</label>
                                    <input type="text" class="form-control" id="system_detail" name="system_detail" placeholder="Enter System Type" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="framework_detail">Framework</label>
                                    <input type="text" class="form-control" id="framework_detail" name="framework_detail" placeholder="Enter Framework" required>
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