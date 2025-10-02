@extends('layout_private.front')

@section('main_admin')
    <div class="row">
        <div class="col-12">
            <div class="card rounded shadow">
                <div class="card-header bg-dark text-light ps-4 py-3 pb-2">
                    <h6 class="h3 fw-bold">Dashboard Page</h6>
                </div>
                <div class="card-body card-body-admin-custom">
                    <div class="row">
                        <div class="col-12">

                            <!-- Sample Cards -->
                            <div class="row">
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-primary shadow-sm h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Views</div>
                                                    <div class="h5 mb-0 fw-bold text-gray-800">1,234</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="bi bi-people fs-2 text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-success shadow-sm h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs fw-bold text-success text-uppercase mb-1">Home</div>
                                                    <div class="h5 mb-0 fw-bold text-gray-800">567</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="bi bi-cart3 fs-2 text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-info shadow-sm h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs fw-bold text-info text-uppercase mb-1">About</div>
                                                    <div class="h5 mb-0 fw-bold text-gray-800">$89,340</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="bi bi-currency-dollar fs-2 text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-warning shadow-sm h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs fw-bold text-warning text-uppercase mb-1">Project</div>
                                                    <div class="h5 mb-0 fw-bold text-gray-800">18</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="bi bi-chat-dots fs-2 text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card shadow-sm">
                                <div class="card-header py-3">
                                    <h6 class="m-0 fw-bold text-primary">Welcome to Admin Panel</h6>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection