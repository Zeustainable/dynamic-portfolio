@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light rounded-top ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Edit Resume Content</h6>
                        <form action="/delete_content/resume/body/{{ $data->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn text-white bg-danger mb-2 rounded">
                                <i class="bi bi-trash-fill"></i>
                                <span class="ms-2 d-none d-sm-inline">Delete Data</span>
                            </button>
                        </form>
                    </div>
                </div>
                <form action="/edit_content/resume/body/{{ $data->id }}" method="POST">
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
            </div>
        </div>
    </div>
@endsection