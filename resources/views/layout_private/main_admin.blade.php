<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg position-sticky top-0 bg-white shadow-sm z-3">
        <div class="container-fluid">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <li class="nav-item dropdown ms-auto list-unstyled m-1">
                <a class="nav-link dropdown-toggle anchor-toggle d-flex align-items-center p-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">Rod Dominic Satsatin</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><a class="dropdown-item" href="/">Logout</a></li>
                </ul>
            </li>
        </div>
    </nav>
    
    <!-- Content Area -->
    <div class="content-area">
        @yield('main_admin')
    </div>
</div>