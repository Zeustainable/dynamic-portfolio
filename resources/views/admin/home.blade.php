@extends('layout_private.front')

@section('main_admin')

    <!-- ================================================= HOME | HERO SECTION ================================================= -->

    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Home Hero</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#homeHeroAddModal">
                            <i class="bi bi-plus-lg"></i>
                            <span class="ms-2 d-none d-sm-inline">Add New Content</span>
                        </button>
                    </div>
                </div>
                <div class="card-body card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-light table-striped text-center">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Position</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($home_hero as $item)
                                    @if($item->is_deleted === 0)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->applicant_name }}</td>
                                            <td>{{ $item->applicant_position }}</td>
                                            <td class="text-ellipsis-custom">{{ $item->content_data }}</td>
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
                                                    <a href="/admin/home/hero/{{ $item->id }}" class="btn bg-warning p-2 rounded">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="/delete_content/resume/header/{{ $item->id }}" method="POST">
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

    <!-- Add New Home Hero | Modal -->
    <div class="modal fade" id="homeHeroAddModal" tabindex="-1" aria-labelledby="homeHeroAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <form action="/add_content/home/hero" method="POST">
                    @csrf
                    <div class="modal-header bg-dark text-light">
                        <h1 class="modal-title fs-5 fw-bold" id="homeHeroAddModalLabel">Add Home Content</h1>
                    </div>
                    <div class="modal-body pb-0 mb-0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="applicant_name">Applicant Name</label>
                            <input type="text" class="form-control" id="applicant_name" name="applicant_name" placeholder="Enter Applicant Name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="applicant_position">Applicant Position</label>
                            <input type="text" class="form-control" id="applicant_position" name="applicant_position" placeholder="Enter Applicant Position" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="content_data">Description</label>
                            <textarea class="form-control" name="content_data" id="content_data" required></textarea>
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