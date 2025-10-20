<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Matrimony</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #14B8A6;
            --primary-dark: #0D9488;
            --primary-light: #5EEAD4;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Sidebar */
        .sidebar {
            background: white;
            width: var(--sidebar-width);
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu .nav-link {
            color: #333;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            background: var(--primary-light);
            color: var(--primary-dark);
        }
        
        .sidebar-menu .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-left: 4px solid var(--primary);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        .stat-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
        }
        
        .stat-card .label {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Table */
        .table-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -var(--sidebar-width);
            }
            
            .sidebar.active {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .main-content.active {
                margin-left: var(--sidebar-width);
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0">
                <i class="bi bi-heart-fill me-2"></i>
                Matrimony
            </h4>
            <small>Admin Panel</small>
        </div>
        
        <div class="sidebar-menu">
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('admin.sliders.index') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                    <i class="bi bi-speedometer2"></i> Sliders
                </a>

                <!-- Blogs Parent Menu -->
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#blogsMenu" role="button" aria-expanded="false" aria-controls="blogsMenu">
                    <span><i class="bi bi-journal-text"></i> Blogs</span>
                    <i class="bi bi-caret-down-fill"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.videoblogs.*') ? 'show' : '' }}" id="blogsMenu">
                    <nav class="nav flex-column ms-3">
                        <a class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">
                            <i class="bi bi-journal-text me-1"></i> Blogs
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.videoblogs.*') ? 'active' : '' }}" href="{{ route('admin.videoblogs.index') }}">
                            <i class="bi bi-camera-reels me-1"></i> Video Blogs
                        </a>
                    </nav>
                </div>

                <!-- Users Parent Menu -->
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#usersMenu" role="button" aria-expanded="false" aria-controls="usersMenu">
                    <span><i class="bi bi-people-fill"></i> Users</span>
                    <i class="bi bi-caret-down-fill"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="usersMenu">
                    <nav class="nav flex-column ms-3">
                        <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people me-1"></i> All Users
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.users.active') ? 'active' : '' }}" href="{{ route('admin.users.active') }}">
                            <i class="bi bi-check-circle me-1"></i> Active Users
                        </a>
                    </nav>
                </div>

                <!-- Packages Parent Menu -->
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#packagesMenu" role="button" aria-expanded="false" aria-controls="packagesMenu">
                    <span><i class="bi bi-box-seam"></i> Packages</span>
                    <i class="bi bi-caret-down-fill"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.packages.*') ? 'show' : '' }}" id="packagesMenu">
                    <nav class="nav flex-column ms-3">
                        <a class="nav-link {{ request()->routeIs('admin.packages.index') ? 'active' : '' }}" href="{{ route('admin.packages.index') }}">
                            <i class="bi bi-list me-1"></i> All Packages
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.packages.create') ? 'active' : '' }}" href="{{ route('admin.packages.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Add Package
                        </a>
                    </nav>
                </div>

                <!-- Biodatas -->
                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#biodatasMenu" role="button" aria-expanded="false" aria-controls="biodatasMenu">
                    <span><i class="bi bi-person-lines-fill"></i> Biodatas</span>
                    <i class="bi bi-caret-down-fill"></i>
                </a>

                <div class="collapse {{ request()->routeIs('admin.biodatas.*') ? 'show' : '' }}" id="biodatasMenu">
                    <nav class="nav flex-column ms-3">
                        <a class="nav-link {{ request()->routeIs('admin.biodatas.index') ? 'active' : '' }}" href="{{ route('admin.biodatas.index') }}">
                            <i class="bi bi-person-lines-fill me-1"></i> All Biodatas
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.biodatas.create') ? 'active' : '' }}" href="{{ route('admin.biodatas.create') }}">
                            <i class="bi bi-person-plus me-1"></i> Add New Biodata
                        </a>
                    </nav>
                </div>

                <a class="nav-link {{ request()->routeIs('admin.about-us.index') ? 'active' : '' }}" href="{{ route('admin.about-us.index') }}">
                    <i class="bi bi-info-circle"></i> About Us
                </a>
                <a class="nav-link {{ request()->routeIs('admin.success-stories.index') ? 'active' : '' }}" href="{{ route('admin.success-stories.index') }}"> 
                    <i class="bi bi-emoji-smile"></i> Success Story
                </a>
                <a class="nav-link {{ request()->routeIs('admin.messages.index') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"> 
                    <i class="bi bi-chat-dots"></i> Messages
                </a>
                <a class="nav-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
                <hr>
                <a class="nav-link" href="{{ route('admin.logout') }}" 
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </nav>
        </div>

    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-primary d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="mb-0 d-none d-md-block">@yield('header')</h4>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" 
                       data-bs-toggle="dropdown">
                        <div class="me-2">
                            <strong>Admin User</strong>
                            <div class="small text-muted">Administrator</div>
                        </div>
                        <i class="bi bi-person-circle" style="font-size: 1.5rem;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @yield("content")

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.main-content').classList.toggle('active');
        });
    </script>
</body>
</html>