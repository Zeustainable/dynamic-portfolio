@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Edit Hero Content</h6>
                        <form action="/delete_content/home/hero/{{ $data->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                <i class="bi bi-trash-fill"></i>
                                <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                            </button>
                        </form>
                    </div>
                </div>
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
            </div>
        </div>
    </div>
@endsection