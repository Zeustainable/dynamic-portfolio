@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Edit Technical Skill Content</h6>
                        <form action="/delete_content/home/technical-skill/{{ $data->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                <i class="bi bi-trash-fill"></i>
                                <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                            </button>
                        </form>
                    </div>
                </div>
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
            </div>
        </div>
    </div>
@endsection