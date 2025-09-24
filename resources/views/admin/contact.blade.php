@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            
            <!-- Sample Cards -->
            <div class="row d-none">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-linkedin text-gray-300 me-2"></i>
                                        LinkedIn
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">https://www.linkedin.com/in/rod-dominic-satsatin/</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-briefcase text-gray-300 me-2"></i>
                                        Jobs180
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">https://rod-dominic-satsatin.jobs180.com/</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-github text-gray-300 me-2"></i>
                                        GitHub
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">https://github.com/Zeustainable</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-facebook text-gray-300 me-2"></i>
                                        Facebook
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">https://www.facebook.com/rdominics/</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-telegram text-gray-300 me-2"></i>
                                        Telegram
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">09763675138</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="fs-5 font-weight-bold text-primary text-uppercase mb-1">
                                        <i class="bi bi-telephone text-gray-300 me-2"></i>
                                        Viber
                                    </div>
                                    <div class="fs-6 mb-0 font-weight-bold text-gray-800">09763675138</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow d-none">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Welcome to Admin Panel</h6>
                </div>
                <div class="card-body">
                    <p>This is a responsive Bootstrap sidebar navigation perfect for admin interfaces. The sidebar features:</p>
                    <ul>
                        <li>Collapsible sidebar with smooth animations</li>
                        <li>Dark theme with clean monotone design</li>
                        <li>Dropdown menus for organized navigation</li>
                        <li>Responsive design that works on mobile</li>
                        <li>Bootstrap icons for visual clarity</li>
                        <li>Active state indicators</li>
                        <li>Notification badges</li>
                    </ul>
                    <p class="mb-0">Click the menu button in the top-left to toggle the sidebar, and try the dropdown menus in the navigation.</p>
                </div>
            </div>

            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Contact Page</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#contactAddModal">
                            <i class="bi bi-plus-lg"></i>
                            <span class="ms-2 d-none d-sm-inline">Add New Contact</span>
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
@endsection