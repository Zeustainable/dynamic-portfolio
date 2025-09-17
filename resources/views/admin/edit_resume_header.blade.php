@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Edit Resume Content</h6>
                        <form action="/delete_content/resume/header/{{ $data->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                <i class="bi bi-trash-fill"></i>
                                <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                            </button>
                        </form>
                    </div>
                </div>
                <form action="/edit_content/resume/header/{{ $data->id }}" method="POST">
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
            </div>
        </div>
    </div>
@endsection