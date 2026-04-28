<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Abet CMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Compiled App CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --sidebar-width: 200px;
            --header-height: 60px;
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f1c40f;
            --info-color: #3498db;
            --light-bg: #f8f9fa;
            --light-card: #ffffff;
            --light-border: #e9ecef;
            --text-primary: #2c3e50;
            --text-secondary: #6c757d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-primary);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding-top: var(--header-height);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
        }

        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .sidebar-content {
            padding: 15px 10px;
            padding-bottom: 30px;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-title {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 10px 0;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.2rem;
        }

        .sidebar-toggle {
            position: absolute;
            top: 15px;
            right: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 5px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar-title {
            transition: all 0.3s ease;
        }

        .main-content.sidebar-collapsed {
            margin-left: 60px;
        }

        .header.sidebar-collapsed {
            left: 60px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 8px 12px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 0.85rem;
        }

        .nav-link span {
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        /* Sidebar header styling */
        .sidebar-header {
            padding: 15px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 8px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-brand:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
        }

        .sidebar-brand i {
            font-size: 1.5rem;
            color: var(--accent-color);
        }

        .sidebar-brand .brand-text h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .sidebar-brand .brand-text small {
            font-size: 0.7rem;
            opacity: 0.8;
            color: rgba(255, 255, 255, 0.7);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            min-height: 100vh;
            margin-top: var(--header-height);
            padding-top: 30px;
            transition: all 0.3s ease;
            background-color: var(--light-bg);
        }

        .header {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: var(--header-height);
            background: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 999;
            padding: 0 20px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .page-title h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
        }

        .page-title small {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: var(--text-primary);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 5px;
            background: transparent;
        }

        .icon-btn:hover {
            transform: scale(1.1);
        }

        .icon-btn i {
            font-size: 1.2rem;
        }

        .icon-btn.edit i {
            color: var(--info-color);
        }

        .icon-btn.delete i {
            color: var(--danger-color);
        }

        .icon-btn.upload i {
            color: var(--success-color);
        }

        .icon-btn.view i {
            color: var(--accent-color);
        }

        .icon-btn.download i {
            color: var(--warning-color);
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .profile-dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .profile-pic {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .profile-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            display: none;
            z-index: 1000;
        }

        .profile-dropdown-menu.show {
            display: block;
        }

        .profile-dropdown-item {
            padding: 8px 20px;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .profile-dropdown-item:hover {
            background: var(--light-bg);
            color: var(--accent-color);
        }

        .profile-dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            background: var(--light-card);
            border: 1px solid var(--light-border);
        }

        .card-header {
            background: var(--light-card);
            color: var(--text-primary);
            padding: 15px 20px;
            border-bottom: 1px solid var(--light-border);
            font-weight: 600;
        }

        .table {
            background: var(--light-card);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--light-border);
        }

        .table thead th {
            background: var(--light-bg);
            color: var(--text-primary);
            border-bottom: 1px solid var(--light-border);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 15px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--light-border);
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .badge.success {
            color: var(--success-color);
            background: rgba(46, 204, 113, 0.1);
        }

        .badge.danger {
            color: var(--danger-color);
            background: rgba(231, 76, 60, 0.1);
        }

        .badge.warning {
            color: var(--warning-color);
            background: rgba(241, 196, 15, 0.1);
        }

        .badge.info {
            color: var(--info-color);
            background: rgba(52, 152, 219, 0.1);
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            background: var(--light-card);
        }

        .modal-header {
            background: var(--light-bg);
            color: var(--text-primary);
            border-bottom: 1px solid var(--light-border);
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid var(--light-border);
            padding: 10px 15px;
            transition: all 0.3s ease;
            background: var(--light-card);
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.1);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .header {
                left: 0;
            }
        }
        
        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin-left: 15px;
            margin-right: 15px;
        }
        
        .sidebar-heading {
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    @php
    function isAdmin() {
        return auth()->check() && auth()->user()->role === 'admin';
    }
    
    function isSuperAdmin() {
        return auth()->check() && auth()->user()->role === 'superadmin';
    }
    
    function isClient() {
        return auth()->check() && auth()->user()->role === 'client';
    }
    @endphp
    @auth
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <button class="sidebar-toggle" id="sidebarCollapseToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <i class="fas fa-tachometer-alt"></i>
                <div class="brand-text sidebar-title">
                    <h5 class="mb-0" style="font-size: 1rem;">Admin Portal</h5>
                    <small class="text-muted" style="font-size: 0.7rem;color:white !important">Abet CMS</small>
                </div>
            </a>
        </div>
        <nav class="nav flex-column">
            
            <!-- <a class="nav-link {{ request()->is('messages*') ? 'active' : '' }}" href="{{ route('messages.index') }}">
                <i class="fas fa-envelope"></i> Messages
            </a>
            <a class="nav-link {{ request()->is('tutorials*') ? 'active' : '' }}" href="{{ route('tutorials.index') }}">
                <i class="fas fa-graduation-cap"></i> Tutorials
            </a>
            <a class="nav-link {{ request()->is('locations*') ? 'active' : '' }}" href="{{ route('locations.index') }}">
                <i class="fas fa-map-marker-alt"></i> Locations
            </a> -->
            @if(isAdmin() || isSuperAdmin())
            <!-- <a class="nav-link {{ request()->is('admin/players*') ? 'active' : '' }}" href="{{ route('admin.players.index') }}">
                <i class="fas fa-tv"></i> Players
            </a> -->
            @endif
            <!-- <a class="nav-link {{ request()->is('layouts*') ? 'active' : '' }}" href="{{ route('layouts.index') }}">
                <i class="fas fa-th-large"></i> Layouts
            </a>
            <a class="nav-link {{ request()->is('content-creation*') ? 'active' : '' }}" href="{{ route('content-creation.index') }}">
                <i class="fas fa-pencil-alt"></i> Content Creation
            </a>
            <a class="nav-link {{ request()->is('data-feeds*') ? 'active' : '' }}" href="{{ route('data-feeds.index') }}">
                <i class="fas fa-rss"></i> Data Feeds
            </a>
            <a class="nav-link {{ request()->is('playlist-groups*') ? 'active' : '' }}" href="{{ route('playlist-groups.index') }}">
                <i class="fas fa-layer-group"></i> Playlist Groups
            </a>
            <a class="nav-link {{ request()->is('playlists*') ? 'active' : '' }}" href="{{ route('playlists.index') }}">
                <i class="fas fa-list"></i> Playlists
            </a>
            @if(!isAdmin() && !isSuperAdmin())
            <a class="nav-link {{ request()->is('media*') ? 'active' : '' }}" href="{{ route('media.index') }}">
                <i class="fas fa-video"></i> Media Manager
            </a>
            @endif -->
            
            @if(isAdmin())
            <div class="nav-divider mt-3 mb-3"></div>
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
           
            <a class="nav-link {{ request()->is('admin/clients*') ? 'active' : '' }}" href="{{ route('admin.clients.index') }}">
                <i class="fas fa-building"></i> <span>Clients</span>
            </a>
            <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="fas fa-users"></i> <span>Users</span>
            </a>
            @endif
        </nav>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <button class="btn btn-link text-white" id="sidebarToggle" style="visibility: hidden">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h4 class="mb-0 text-white">@yield('page-title', 'Dashboard')</h4>
                <small class="text-white-50">@yield('page-subtitle', 'Admin Panel')</small>
            </div>
        </div>
        <div class="header-right">
            <div class="profile-dropdown">
                <a href="#" class="profile-dropdown-toggle" id="profileDropdown">
                    <img src="{{ url('images/user.png') }}" alt="Profile" class="profile-pic" onerror="this.src='https://via.placeholder.com/35'">
                    <span class="text-white">{{ Auth::user()->name }}</span>
                </a>
                <div class="profile-dropdown-menu" id="profileMenu">
                    <a href="{{ route('profile') }}" class="profile-dropdown-item">
                        <i class="fas fa-user"></i> Profile
                    </a>
                    <a href="{{ route('logout') }}" class="profile-dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>
    @else
    <!-- Main Content for Guest Users -->
    <main class="container mt-5">
        @yield('content')
    </main>
    @endauth

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Toggle sidebar collapse
        document.getElementById('sidebarCollapseToggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const header = document.querySelector('.header');
            const toggleIcon = this.querySelector('i');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
            header.classList.toggle('sidebar-collapsed');
            
            // Change icon
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.className = 'fas fa-angle-right';
            } else {
                toggleIcon.className = 'fas fa-bars';
            }
            
            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });

        // Restore sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.querySelector('.main-content');
                const header = document.querySelector('.header');
                const toggleIcon = document.getElementById('sidebarCollapseToggle')?.querySelector('i');
                
                if (sidebar && mainContent && header && toggleIcon) {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('sidebar-collapsed');
                    header.classList.add('sidebar-collapsed');
                    toggleIcon.className = 'fas fa-angle-right';
                }
            }
        });

        // Profile dropdown toggle
        document.getElementById('profileDropdown')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('profileMenu').classList.toggle('show');
        });

        // Allow navigation for dropdown items
        document.querySelectorAll('.profile-dropdown-item').forEach(function(item) {
            item.addEventListener('click', function(e) {
                // Allow normal navigation, don't prevent default
                document.getElementById('profileMenu').classList.remove('show');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const profileMenu = document.getElementById('profileMenu');
            const profileDropdown = document.getElementById('profileDropdown');
            
            if (profileMenu && profileDropdown) {
                if (!profileDropdown.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.remove('show');
                }
            }
        });

        // Add animation classes to elements when they come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        // Observe all cards and tables
        document.querySelectorAll('.card, .table').forEach(el => observer.observe(el));
    </script>
    @yield('scripts')
</body>
</html> 