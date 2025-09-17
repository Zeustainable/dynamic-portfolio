@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <div class="d-flex justify-content-between">
                        <h6 class="h3 fw-bold">Project Page</h6>
                        <button type="button" class="btn btn-light mb-2" data-bs-toggle="modal" data-bs-target="#projectAddModal">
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