<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Client Portal') - Abet CMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        .sidebar-content {
            padding: 15px 12px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 8px 12px;
            margin: 2px 0;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .nav-link span {
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-link i {
            width: 16px;
            text-align: center;
            margin-right: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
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

        .main-content.sidebar-collapsed {
            margin-left: 60px;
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

        .header.sidebar-collapsed {
            left: 60px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: transparent;
            font-weight: 600;
            border-bottom: 1px solid var(--light-border);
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

        @yield('styles')
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <button class="sidebar-toggle" id="sidebarCollapseToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="text-center mb-3 sidebar-title">
            <h5 class="mb-0" style="font-size: 1rem;">Client Portal</h5>
            <small class="text-muted" style="font-size: 0.7rem;color:white !important">Abet CMS</small>
        </div>
        <nav class="nav flex-column">
            <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->is('client/dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('client.messages.index') }}" class="nav-link {{ request()->is('client/messages*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> <span>Messages</span>
            </a>
            <a href="{{ route('client.playlists.index') }}" class="nav-link {{ request()->is('client/playlists*') ? 'active' : '' }}">
                <i class="fas fa-list"></i> <span>Tutorials</span>
            </a>
            <a href="{{ route('client.locations.index') }}" class="nav-link {{ request()->is('client/locations*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i> <span>Locations</span>
            </a>
            <a href="{{ route('client.layouts.index') }}" class="nav-link {{ request()->is('client/layouts*') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> <span>Layouts</span>
            </a>
            <a href="{{ route('client.content-creation.index') }}" class="nav-link {{ request()->is('client/content-creation*') ? 'active' : '' }}">
                <i class="fas fa-edit"></i> <span>Content Creation</span>
            </a>
            <a href="{{ route('client.data-feeds.index') }}" class="nav-link {{ request()->is('client/data-feeds*') ? 'active' : '' }}">
                <i class="fas fa-rss"></i> <span>Data Feeds</span>
            </a>
            <a href="{{ route('client.playlist-groups.index') }}" class="nav-link {{ request()->is('client/playlist-groups*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i> <span>Playlist Groups</span>
            </a>
            <a href="{{ route('client.playlists.index') }}" class="nav-link {{ request()->is('client/playlists*') ? 'active' : '' }}">
                <i class="fas fa-list"></i> <span>Playlists</span>
            </a>
            <a href="{{ route('client.devices.index') }}" class="nav-link {{ request()->is('client/devices*') ? 'active' : '' }}">
                <i class="fas fa-desktop"></i> <span>Players</span>
            </a>
            <a href="{{ route('client.media.index') }}" class="nav-link {{ request()->is('client/media*') ? 'active' : '' }}">
                <i class="fas fa-video"></i> <span>Media Manager</span>
            </a>
            <a href="{{ route('client.password.edit') }}" class="nav-link {{ request()->is('client/settings/password') ? 'active' : '' }}">
                <i class="fas fa-key"></i> <span>Change Password</span>
            </a>
        </nav>
    </div>

    <!-- Header -->
    <header class="header">
        <button class="btn btn-link text-white" id="sidebarToggle" style="visibility: hidden">
            <i class="fas fa-bars"></i>
        </button>
        <div class="profile-dropdown">
            <a href="#" class="profile-dropdown-toggle" id="profileDropdown">
                <img src="{{ url('images/user.png') }}" alt="Profile" class="profile-pic" onerror="this.src='https://via.placeholder.com/35'">
                <span class="text-white">{{ Auth::guard('client')->user()->name }} ({{ Auth::guard('client')->user()->company_name }})</span>
            </a>
            <div class="profile-dropdown-menu" id="profileMenu">
                <a href="{{ route('client.profile') }}" class="profile-dropdown-item">
                    <i class="fas fa-user"></i> My Profile
                </a>
                <a href="{{ route('client.password.edit') }}" class="profile-dropdown-item">
                    <i class="fas fa-key"></i> Change Password
                </a>
                <a href="{{ route('client.logout') }}" class="profile-dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('client.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Toggle sidebar collapse
        document.getElementById('sidebarCollapseToggle').addEventListener('click', function() {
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
                const toggleIcon = document.getElementById('sidebarCollapseToggle').querySelector('i');
                
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
                header.classList.add('sidebar-collapsed');
                toggleIcon.className = 'fas fa-angle-right';
            }
        });

        // Profile dropdown
        document.getElementById('profileDropdown').addEventListener('click', function(e) {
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
    </script>
    
    @yield('scripts')
</body>
</html>

