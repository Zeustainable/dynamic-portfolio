<!-- Sidebar (Desktop) -->
<nav class="sidebar d-none d-lg-block" id="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            <i class="bi bi-shield-lock-fill me-2"></i>
            <span class="fw-bold text-uppercase">
                Admin Panel
            </span>
        </a>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item mb-2 mt-1 pt-1">
            <a class="nav-link text-white {{ $active == 'admin_dashboard' ? 'active' : '' }}" href="/admin/dashboard">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_home' ? 'active' : '' }}" href="/admin/home">
                <i class="bi bi-house-door me-2"></i> Home
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_about' ? 'active' : '' }}" href="/admin/about">
                <i class="bi bi-person me-2"></i> About
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_project' ? 'active' : '' }}" href="/admin/project">
                <i class="bi bi-box-seam me-2"></i> Project
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_contact' ? 'active' : '' }}" href="/admin/contact">
                <i class="bi bi-chat-dots me-2"></i> Contact
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_custom' ? 'active' : '' }}" href="/admin/home/custom/1">
                <i class="bi bi-palette me-2"></i> Customize
            </a>
        </li>
    </ul>
</nav>

<!-- Sidebar (Mobile) -->
<nav class="mobileSidebar d-lg-none" id="mobileSidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <a href="#" class="sidebar-brand d-flex align-items-center">
            <i class="bi bi-shield-lock-fill me-2"></i>
            <span class="text-uppercase">
                Admin Panel
            </span>
        </a>

        <!-- Only shows on mobile -->
        <button class="d-lg-none sidebar-toggle sidebar-toggle-custom text-light mx-1" id="sidebarToggleTwo">
            <i class="bi bi-list"></i>
        </button>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item mb-2 mt-1 pt-1">
            <a class="nav-link text-white {{ $active == 'admin_dashboard' ? 'active' : '' }}" href="/admin/dashboard">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_home' ? 'active' : '' }}" href="/admin/home">
                <i class="bi bi-house-door me-2"></i> Home
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_about' ? 'active' : '' }}" href="/admin/about">
                <i class="bi bi-person me-2"></i> About
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_project' ? 'active' : '' }}" href="/admin/project">
                <i class="bi bi-box-seam me-2"></i> Project
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_contact' ? 'active' : '' }}" href="/admin/contact">
                <i class="bi bi-chat-dots me-2"></i> Contact
            </a>
        </li>
        <li class="nav-item my-1 pt-2" style="border-top: 1px solid #343a40;">
            <a class="nav-link text-white {{ $active == 'admin_custom' ? 'active' : '' }}" href="/admin/home/custom/1">
                <i class="bi bi-palette me-2"></i> Customize
            </a>
        </li>
    </ul>
</nav>

<div id="sidebarOverlay"></div>
  
<!-- <div class="d-none">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#productsMenu" aria-expanded="false">
            <i class="bi bi-box-seam"></i>
            Products
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse" id="productsMenu">
            <div class="dropdown-menu show position-static shadow-none border-0">
                <a class="dropdown-item" href="#all-products">All Products</a>
                <a class="dropdown-item" href="#add-product">Add Product</a>
                <a class="dropdown-item" href="#categories">Categories</a>
                <a class="dropdown-item" href="#inventory">Inventory</a>
            </div>
        </div>
    </li>
    
    <li class="nav-item">
        <a class="nav-link" href="#orders">
            <i class="bi bi-cart3"></i>
            Orders
        </a>
    </li>
    
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#reportsMenu" aria-expanded="false">
            <i class="bi bi-bar-chart"></i>
            Reports
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse" id="reportsMenu">
            <div class="dropdown-menu show position-static shadow-none border-0">
                <a class="dropdown-item" href="#sales-report">Sales Report</a>
                <a class="dropdown-item" href="#user-analytics">User Analytics</a>
                <a class="dropdown-item" href="#revenue-report">Revenue Report</a>
            </div>
        </div>
    </li>
    
    <li class="nav-item">
        <a class="nav-link" href="#messages">
            <i class="bi bi-chat-dots"></i>
            Messages
            <span class="badge bg-danger ms-auto">3</span>
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link" href="#settings">
            <i class="bi bi-gear"></i>
            Settings
        </a>
    </li>
    
    <li class="nav-item mt-4 pt-4" style="border-top: 1px solid #343a40;">
        <a class="nav-link" href="#profile">
            <i class="bi bi-person-circle"></i>
            Profile
        </a>
    </li>
</div> -->