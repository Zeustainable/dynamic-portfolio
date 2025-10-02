@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <form action="/edit_content/home/custom/1" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-header rounded-top bg-dark text-light ps-4 py-3 pb-2">
                        <div class="d-flex justify-content-between">
                            <h6 class="h3 fw-bold">Customize Page</h6>
                            <button type="submit" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#homeTechnicalSkillsAddModal">
                                <i class="bi bi-arrow-repeat"></i>
                                <span class="ms-2 d-none d-sm-inline">Update Page</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body card-body-admin-custom">
                        <div class="row mb-2">
                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-semibold" for="header_text">Header Text</label>
                                <input type="text" class="form-control" id="header_text" name="header_text" value="{{ $data->header_text }}" placeholder="Enter Header Text" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-semibold" for="background_color">Background Color</label>
                                <select class="form-select" name="background_color" id="background_color" required>
                                    <option {{ $data->background_color == 'bg-light' ? 'selected' : '' }} value="bg-light">White</option>
                                    <option {{ $data->background_color == 'bg-danger' ? 'selected' : '' }} value="bg-danger">Red</option>
                                    <option {{ $data->background_color == 'bg-warning' ? 'selected' : '' }} value="bg-warning">Yellow</option>
                                    <option {{ $data->background_color == 'bg-success' ? 'selected' : '' }} value="bg-success">Green</option>
                                    <option {{ $data->background_color == 'bg-info' ? 'selected' : '' }} value="bg-info">Light Blue</option>
                                    <option {{ $data->background_color == 'bg-primary' ? 'selected' : '' }} value="bg-primary">Blue</option>
                                    <option {{ $data->background_color == 'bg-secondary' ? 'selected' : '' }} value="bg-secondary">Gray</option>
                                    <option {{ $data->background_color == 'bg-dark' ? 'selected' : '' }} value="bg-dark">Black</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label fw-semibold" for="text_color">Text Color</label>
                                <select class="form-select" name="text_color" id="text_color" required>
                                    <option {{ $data->text_color == 'text-light' ? 'selected' : '' }} value="text-light">White</option>
                                    <option {{ $data->text_color == 'text-danger' ? 'selected' : '' }} value="text-danger">Red</option>
                                    <option {{ $data->text_color == 'text-warning' ? 'selected' : '' }} value="text-warning">Yellow</option>
                                    <option {{ $data->text_color == 'text-success' ? 'selected' : '' }} value="text-success">Green</option>
                                    <option {{ $data->text_color == 'text-info' ? 'selected' : '' }} value="text-info">Light Blue</option>
                                    <option {{ $data->text_color == 'text-primary' ? 'selected' : '' }} value="text-primary">Blue</option>
                                    <option {{ $data->text_color == 'text-secondary' ? 'selected' : '' }} value="text-secondary">Gray</option>
                                    <option {{ $data->text_color == 'text-dark' ? 'selected' : '' }} value="text-dark">Black</option>
                                </select>
                            </div> 
                        </div>

                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h1 class="fw-bold fs-6 pt-2"><i class="bi bi-caret-up-fill me-2"></i>Header Preview</h1>
                            </div>
                            <div class="card-body shadow-sm">
                                <div class="border rounded shadow-sm overflow-hidden">
                                    <section class="section-header">
                                        <nav class="navbar navbar-expand-lg {{ $data->background_color }} position-static w-100" data-bs-theme="dark">
                                            <div class="container">

                                                <!-- LOGO | HOME -->
                                                <span data-aos="fade-down" data-aos-duration="1000" class="fs-2 {{ $data->text_color }} text-decoration-none fw-bold">{{ $data->header_text }}</span>

                                                <!-- MOBILE TOGGLE -->
                                                <button data-aos="fade-down" data-aos-duration="1400" class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                                                    <span class="navbar-toggler-icon"></span>
                                                </button>

                                                <!-- NAVIGATION LINKS + BUTTONS | DESKTOP VIEW -->
                                                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

                                                    <!-- HOME NAVIGATION -->
                                                    <div class="d-flex flex-grow-1 justify-content-center">
                                                        <div class="navbar-nav gap-3">
                                                            <span data-aos="fade-down" data-aos-duration="1200" class="{{ $data->text_color }} mx-1 fs-6">Home</span>
                                                            <span data-aos="fade-down" data-aos-duration="1400" class="{{ $data->text_color }} mx-1 fs-6">About</span>
                                                            <span data-aos="fade-down" data-aos-duration="1600" class="{{ $data->text_color }} mx-1 fs-6">Project</span>
                                                            <span data-aos="fade-down" data-aos-duration="1800" class="{{ $data->text_color }} mx-1 fs-6">Contact</span>
                                                        </div>
                                                    </div>

                                                    <!-- FUNCTIONAL NAVIGATION -->
                                                    <div class="div-button d-flex justify-content-end">
                                                        <span data-aos="fade-down" data-aos-duration="2000" class="btn btn-outline-{{ str_replace('text-', '', $data->text_color) }} {{ $data->text_color }} text-decoration-none rounded p-1 px-4 m-1" style="cursor: default;">Calculator</span>
                                                        <span data-aos="fade-down" data-aos-duration="2200" class="btn btn-{{ str_replace('text-', '', $data->text_color) }} text-decoration-none text-{{ str_replace('bg-', '', $data->background_color) }} rounded p-1 px-4 m-1" style="cursor: default;">C.R.U.D</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </nav>
                                    </section>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 mb-2">
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-semibold" for="footer_main_text">Footer Main Text</label>
                                <input type="text" class="form-control" id="footer_main_text" name="footer_main_text" value="{{ $data->footer_main_text }}" placeholder="Enter Footer Main Text" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label fw-semibold" for="footer_sub_text">Footer Sub Text</label>
                                <input type="text" class="form-control" id="footer_sub_text" name="footer_sub_text" value="{{ $data->footer_sub_text }}" placeholder="Enter Footer Sub Text" required>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h1 class="fw-bold fs-6 pt-2"><i class="bi bi-caret-down-fill me-2"></i>Footer Preview</h1>
                            </div>
                            <div class="card-body shadow-sm">
                                <div class="border rounded shadow-sm overflow-hidden">
                                    <section class="section-footer container-fluid {{ $data->background_color }} py-5">
                                        <section class="container">
                                            <div class="row align-items-center">

                                                <!-- COLUMN ONE | LEFT SIDE -->
                                                <div class="col-md-6 text-md-start text-center mb-3 mb-md-0">
                                                    <h1 class="{{ $data->text_color }} fs-3 fw-bolder mb-0">{{ $data->footer_main_text }}</h1>
                                                    <p class="{{ $data->text_color }} fs-6 fw-light mb-0">© {{ date('Y') }} {{ $data->footer_sub_text }}. All rights reserved.</p>
                                                </div>

                                                <!-- COLUMN TWO | RIGHT SIDE -->
                                                <div class="col-md-6 d-flex justify-content-md-end justify-content-center align-items-center gap-3">
                                                    <span><i class="fs-4 {{ $data->text_color }} bi bi-{{ $data->icon_slot_one }}"></i></span>
                                                    <span><i class="fs-4 {{ $data->text_color }} bi bi-{{ $data->icon_slot_two }}"></i></span>
                                                    <span><i class="fs-4 {{ $data->text_color }} bi bi-{{ $data->icon_slot_three }}"></i></span>
                                                    <span><i class="fs-4 {{ $data->text_color }} bi bi-{{ $data->icon_slot_four }}"></i></span>
                                                </div>
                                            </div>
                                        </section>
                                    </section>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mt-4">
                                <div class="card">
                                    <div class="card-header bg-dark text-white d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input me-3" id="disable_slot_one" style="width: 20px; height: 20px; cursor: pointer;">
                                        <label for="disable_slot_one" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot One</label>
                                    </div>
                                    <div class="card-body shadow-sm">
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold" for="icon_slot_one"><i class="bi bi-image me-2"></i>Icon</label>
                                                <input type="text" class="form-control" id="icon_slot_one" name="icon_slot_one" value="{{ $data->icon_slot_one }}" placeholder="Enter Icon">
                                            </div>
                                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                                <label class="form-label fw-semibold" for="url_slot_one"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                <input type="text" class="form-control" id="url_slot_one" name="url_slot_one" value="{{ $data->url_slot_one }}" placeholder="Enter URL">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-4">
                                <div class="card">
                                    <div class="card-header bg-dark text-white d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input me-3" id="disable_slot_two" style="width: 20px; height: 20px; cursor: pointer;">
                                        <label for="disable_slot_two" class="form-label fw-bold fs-6 pt-2" style="cursor: pointer;">Slot Two</label>
                                    </div>
                                    <div class="card-body shadow-sm">
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold" for="icon_slot_two"><i class="bi bi-image me-2"></i>Icon</label>
                                                <input type="text" class="form-control" id="icon_slot_two" name="icon_slot_two" value="{{ $data->icon_slot_two }}" placeholder="Enter Icon">
                                            </div>
                                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                                <label class="form-label fw-semibold" for="url_slot_two"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                <input type="text" class="form-control" id="url_slot_two" name="url_slot_two" value="{{ $data->url_slot_two }}" placeholder="Enter URL">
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
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold" for="icon_slot_three"><i class="bi bi-image me-2"></i>Icon</label>
                                                <input type="text" class="form-control" id="icon_slot_three" name="icon_slot_three" value="{{ $data->icon_slot_three }}" placeholder="Enter Icon">
                                            </div>
                                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                                <label class="form-label fw-semibold" for="url_slot_three"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                <input type="text" class="form-control" id="url_slot_three" name="url_slot_three" value="{{ $data->url_slot_three }}" placeholder="Enter URL">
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
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label fw-semibold" for="icon_slot_four"><i class="bi bi-image me-2"></i>Icon</label>
                                                <input type="text" class="form-control" id="icon_slot_four" name="icon_slot_four" value="{{ $data->icon_slot_four }}" placeholder="Enter Icon">
                                            </div>
                                            <div class="col-12 col-md-6 mt-3 mt-md-0">
                                                <label class="form-label fw-semibold" for="url_slot_four"><i class="bi bi-link-45deg me-2"></i>URL</label>
                                                <input type="text" class="form-control" id="url_slot_four" name="url_slot_four" value="{{ $data->url_slot_four }}" placeholder="Enter URL">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function initSlot(slot, iconVal, urlVal) {
            const checkbox = document.getElementById(`disable_slot_${slot}`);
            const iconInput = document.getElementById(`icon_slot_${slot}`);
            const urlInput = document.getElementById(`url_slot_${slot}`);

            // Initial state
            if (iconInput.value && urlInput.value) {
                checkbox.checked = true;
                iconInput.readOnly = false;
                urlInput.readOnly = false;
                iconInput.required = true;
                urlInput.required = true;
            } else {
                checkbox.checked = false;
                iconInput.value = '';
                urlInput.value = '';
                iconInput.readOnly = true;
                urlInput.readOnly = true;
                iconInput.required = false;
                urlInput.required = false;
            }

            // Toggle event
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    iconInput.readOnly = false;
                    urlInput.readOnly = false;
                    iconInput.required = true;
                    urlInput.required = true;
                    iconInput.value = iconVal;
                    urlInput.value = urlVal;
                } else {
                    iconInput.value = '';
                    urlInput.value = '';
                    iconInput.readOnly = true;
                    urlInput.readOnly = true;
                    iconInput.required = false;
                    urlInput.required = false;
                }
            });
        }

        // Initialize all slots
        initSlot("one",   "{{ $data->icon_slot_one }}",   "{{ $data->url_slot_one }}");
        initSlot("two",   "{{ $data->icon_slot_two }}",   "{{ $data->url_slot_two }}");
        initSlot("three", "{{ $data->icon_slot_three }}", "{{ $data->url_slot_three }}");
        initSlot("four",  "{{ $data->icon_slot_four }}",  "{{ $data->url_slot_four }}");
    </script>
@endsection