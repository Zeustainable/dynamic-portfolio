<div class="main-content" id="mainContent">
    <nav class="navbar navbar-expand-lg position-sticky top-0 bg-white shadow-sm z-3">
        <div class="container-fluid">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <li class="nav-item dropdown ms-auto list-unstyled m-1">
                <a class="nav-link dropdown-toggle anchor-toggle d-flex align-items-center p-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->first_name ?? '' }} {{ auth()->user()->last_name ?? '' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/admin/profile">Profile</a></li>
                    <li>
                        <form action="/auth/logout" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </div>
    </nav>
    
    <div class="content-area">
        @yield('main_admin')
    </div>
</div>