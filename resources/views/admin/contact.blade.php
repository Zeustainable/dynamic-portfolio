@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">Contact</h1>
            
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

            <div class="table-responsive shadow rounded bg-dark p-2">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>Jacob</td>
                            <td>Thornton</td>
                            <td>@fat</td>
                        </tr>
                        <tr>
                            <th scope="row">3</th>
                            <td>John</td>
                            <td>Doe</td>
                            <td>@social</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection