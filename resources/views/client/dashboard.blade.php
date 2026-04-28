<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Abet CMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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

         

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 10px 15px;
            margin: 3px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white;
            background: rgba.sidebar(255, 255, 255, 0.2);
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
            transition: all 0.3s ease;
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

        .stat-card .card-body {
            padding: 1.5rem;
        }

        .stat-card .icon {
            font-size: 2rem;
            margin-right: 1rem;
        }

        .stat-card .number {
            font-size: 1rem;
            font-weight: 700;
        }

        .stat-card .media-size-unit {
            font-size: 0.7rem;
            font-weight: 600;
        }

        .stat-card .label {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .quick-actions {
            display: flex;
            gap: 10px;
        }

        .quick-actions .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .quick-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .clickable-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .clickable-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .clickable-card .card-body {
            transition: all 0.3s ease;
        }

        .clickable-card:hover .card-body {
            background-color: rgba(0,0,0,0.02);
        }

        /* Six cards per row on large screens */
        .col-6th { width: 100%; }
        @media (min-width: 576px) { .col-6th { flex: 0 0 50%; max-width: 50%; } }
        @media (min-width: 768px) { .col-6th { flex: 0 0 33.333333%; max-width: 33.333333%; } }
        @media (min-width: 992px) { .col-6th { flex: 0 0 16.666667%; max-width: 16.666667%; } }

        @media (max-width: 768px) {
            .quick-actions {
                flex-direction: column;
                width: 100%;
                margin-top: 15px;
            }
            
            .quick-actions .btn {
                width: 100%;
            }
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

        .main-content.sidebar-collapsed {
            margin-left: 60px;
        }

        .header.sidebar-collapsed {
            left: 60px;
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
            <a href="{{ route('client.devices.index') }}" class="nav-link {{ request()->is('client/devices*') ? 'active' : '' }}">
                <i class="fas fa-desktop"></i> <span>Tutorials</span>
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
                <img src="{{ url('images/user.png') }}" alt="Profile" class="profile-pic">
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
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard</h2>
                <div class="quick-actions">
                    <a href="{{ route('client.media.create') }}" class="btn btn-success me-2">
                        <i class="fas fa-upload me-1"></i>Upload Media
                    </a>
                    <a href="{{ route('client.playlists.create') }}" class="btn btn-warning">
                        <i class="fas fa-list me-1"></i>Create Playlist
                    </a>
                </div>
            </div>
            
            <div class="row">
                <div class="col-6th">
                    <a href="{{ route('client.devices.index') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-primary">
                                    <i class="fas fa-desktop"></i>
                                </div>
                                <div>
                                    <div class="number">{{ $stats['total_devices'] }}</div>
                                    <div class="label">Total Players</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6th">
                    <a href="{{ route('client.players.online') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <div class="number" id="online-devices-count">{{ $stats['online_devices'] }}</div>
                                    <div class="label">Online Players</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6th">
                    <a href="{{ route('client.playlists.index') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-warning">
                                    <i class="fas fa-list"></i>
                                </div>
                                <div>
                                    <div class="number">{{ $stats['total_playlists'] }}</div>
                                    <div class="label">Playlists</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6th">
                    <a href="{{ route('client.media.index') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-info">
                                    <i class="fas fa-video"></i>
                                </div>
                                <div>
                                    <div class="number">{{ $stats['total_media'] }}</div>
                                    <div class="label">Media Files</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6th">
                    <a href="{{ route('client.media.index') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-purple" style="color: #9b59b6;">
                                    <i class="fas fa-hdd"></i>
                                </div>
                                <div>
                                    <div class="number">
                                        {{ $stats['total_media_size_number'] ?? '0' }} 
                                        <span class="media-size-unit">{{ $stats['total_media_size_unit'] ?? 'Bytes' }}</span>
                                    </div>
                                    <div class="label">Media Size</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6th">
                    <a href="{{ route('client.players.index') }}" class="text-decoration-none">
                        <div class="card stat-card clickable-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon text-danger">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                                <div>
                                    <div class="number">{{ $stats['offline_for_day'] }}</div>
                                    <div class="label">Offline for day</div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
               
            </div>
            
            <!-- Additional Statistics Row -->
            
            

            <!-- Analytics Graphs -->
            <div class="row mt-4">
                <div class="col-lg-4 mb-3">
                    <div class="card h-100">
                        <div class="card-header"><strong>Online vs Offline</strong></div>
                        <div class="card-body">
                            <canvas id="chartOnlineOffline" height="220"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card h-100">
                        <div class="card-header"><strong>Players by Location</strong></div>
                        <div class="card-body">
                            <canvas id="chartByLocation" height="220"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card h-100">
                        <div class="card-header"><strong>Active Devices (7 days)</strong></div>
                        <div class="card-body">
                            <canvas id="chartActiveByDay" height="220"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Recent Activities</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                @forelse($recent_activities as $activity)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="{{ $activity['icon'] }} {{ $activity['color'] }} me-2"></i>
                                        {{ $activity['title'] }}
                                        <small class="d-block text-muted">{{ $activity['description'] }}</small>
                                    </div>
                                    <small class="text-muted">{{ $activity['time'] }}</small>
                                </li>
                                @empty
                                <li class="list-group-item text-center text-muted">
                                    <i class="fas fa-info-circle me-2"></i>
                                    No recent activities
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Players Status</h5>
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <small class="text-muted" id="last-updated-time" style="font-size: 0.75rem;">
                                    <i class="fas fa-circle" id="polling-indicator" style="color: #28a745; font-size: 0.5rem; margin-right: 4px; animation: pulse 2s infinite;"></i>
                                    <i class="fas fa-sync-alt fa-spin" id="refresh-spinner" style="display: none; margin-right: 4px;"></i>
                                    <span id="last-updated-text">Auto-refreshing...</span>
                                </small>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="manual-refresh-btn" title="Refresh Now">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <style>
                                @keyframes pulse {
                                    0%, 100% { opacity: 1; }
                                    50% { opacity: 0.3; }
                                }
                            </style>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush" id="players-status-list">
                                @forelse($recent_devices as $device)
                                <li class="list-group-item d-flex justify-content-between align-items-center" data-device-id="{{ $device->id ?? $loop->index }}" data-device-name="{{ $device->name }}">
                                    <div>
                                        <i class="fas fa-desktop me-2"></i>
                                        <span class="device-name">{{ $device->name }}</span>
                                        @if($device->location)
                                            <small class="d-block text-muted device-location">{{ $device->location }}</small>
                                        @endif
                                    </div>
                                    <span class="badge device-status-badge {{ $device->status === 'online' ? 'bg-success' : 'bg-danger' }} rounded-pill" data-status="{{ $device->status }}">
                                        {{ ucfirst($device->status) }}
                                    </span>
                                </li>
                                @empty
                                <li class="list-group-item text-center text-muted">
                                    <i class="fas fa-info-circle me-2"></i>
                                    No devices found.
                                </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        // Charts - Store chart instances globally so they can be updated
        window.chartOnlineOffline = null;
        (function(){
            try {
                const onlineOffline = JSON.parse(@json(json_encode($analytics['onlineOffline'] ?? ['labels'=>[], 'data'=>[]])));
                const byLocation = JSON.parse(@json(json_encode($analytics['byLocation'] ?? ['labels'=>[], 'data'=>[]])));
                const activeByDay = JSON.parse(@json(json_encode($analytics['activeByDay'] ?? ['labels'=>[], 'data'=>[]])));

                const c1 = document.getElementById('chartOnlineOffline');
                if (c1 && window.Chart) {
                    window.chartOnlineOffline = new Chart(c1, { 
                        type: 'doughnut', 
                        data: { 
                            labels: onlineOffline.labels, 
                            datasets: [{ 
                                data: onlineOffline.data, 
                                backgroundColor: ['#2ecc71', '#e74c3c'] 
                            }]
                        }, 
                        options: { 
                            plugins: { 
                                legend: { position: 'bottom' } 
                            },
                            animation: {
                                animateRotate: true,
                                animateScale: false
                            }
                        } 
                    });
                    console.log('Chart initialized:', window.chartOnlineOffline);
                }

                const c2 = document.getElementById('chartByLocation');
                if (c2 && window.Chart) new Chart(c2, { type: 'bar', data: { labels: byLocation.labels, datasets: [{ label: 'Players', data: byLocation.data, backgroundColor: '#3498db' }]}, options: { scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } } });

                const c3 = document.getElementById('chartActiveByDay');
                if (c3 && window.Chart) new Chart(c3, { type: 'line', data: { labels: activeByDay.labels, datasets: [{ label: 'Active', data: activeByDay.data, borderColor: '#9b59b6', backgroundColor: 'rgba(155,89,182,0.15)', fill: true, tension: 0.35 }]}, options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
            } catch (e) {
                console.error('Error initializing charts:', e);
            }
        })();

        // Real-time device status updates
        (function() {
            const statusEndpoint = '{{ route("client.api.device-statuses") }}';
            const pollInterval = 2000; // Poll every 2 seconds for faster updates
            let pollTimer = null;
            let isPolling = false;
            const refreshSpinner = document.getElementById('refresh-spinner');
            const lastUpdatedText = document.getElementById('last-updated-text');
            const manualRefreshBtn = document.getElementById('manual-refresh-btn');

            // Verify endpoint URL
            console.log('Status endpoint:', statusEndpoint);

            function updateLastUpdatedTime() {
                const now = new Date();
                const timeStr = now.toLocaleTimeString();
                if (lastUpdatedText) {
                    lastUpdatedText.textContent = 'Updated: ' + timeStr;
                }
            }

            function updateDeviceStatuses(showSpinner = false) {
                if (isPolling) {
                    console.log('Already polling, skipping...');
                    return; // Prevent concurrent requests
                }
                isPolling = true;

                // Show spinner only on manual refresh
                if (showSpinner && refreshSpinner) {
                    refreshSpinner.style.display = 'inline-block';
                }

                console.log('Fetching device statuses from:', statusEndpoint);

                fetch(statusEndpoint, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    credentials: 'same-origin',
                    cache: 'no-cache'
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received data:', data);
                    if (data.success) {
                        // Update online devices count
                        const onlineCountEl = document.getElementById('online-devices-count');
                        if (onlineCountEl) {
                            const oldCount = onlineCountEl.textContent;
                            onlineCountEl.textContent = data.stats.online_devices;
                            if (oldCount !== data.stats.online_devices) {
                                console.log('Online count updated:', oldCount, '->', data.stats.online_devices);
                            }
                        }

                        // Update Online vs Offline chart
                        if (window.chartOnlineOffline && data.stats.hasOwnProperty('offline_devices')) {
                            const onlineCount = data.stats.online_devices || 0;
                            const offlineCount = data.stats.offline_devices || 0;
                            
                            // Update chart data
                            window.chartOnlineOffline.data.datasets[0].data = [onlineCount, offlineCount];
                            window.chartOnlineOffline.update('none'); // 'none' mode for smooth update without animation
                            console.log('Chart updated - Online:', onlineCount, 'Offline:', offlineCount);
                        } else {
                            if (!window.chartOnlineOffline) {
                                console.warn('Chart instance not found');
                            }
                        }

                        // Update device status badges
                        const statusList = document.getElementById('players-status-list');
                        if (statusList && data.devices && data.devices.length > 0) {
                            data.devices.forEach(device => {
                                // Try to find existing device by ID first, then by name
                                let deviceItem = null;
                                if (device.id) {
                                    deviceItem = statusList.querySelector('li[data-device-id="' + device.id + '"]');
                                }
                                if (!deviceItem) {
                                    // Fallback to name matching
                                    const deviceItems = statusList.querySelectorAll('li[data-device-name]');
                                    deviceItems.forEach(item => {
                                        const deviceName = item.getAttribute('data-device-name');
                                        if (deviceName === device.name) {
                                            deviceItem = item;
                                        }
                                    });
                                }
                                
                                if (deviceItem) {
                                    const badge = deviceItem.querySelector('.device-status-badge');
                                    if (badge) {
                                        const currentStatus = badge.getAttribute('data-status');
                                        // Always update to ensure it's current
                                        if (currentStatus !== device.status) {
                                            console.log('Status changed for', device.name, ':', currentStatus, '->', device.status);
                                            // Update badge class and text
                                            badge.className = 'badge device-status-badge rounded-pill ' + 
                                                (device.status === 'online' ? 'bg-success' : 'bg-danger');
                                            badge.setAttribute('data-status', device.status);
                                            badge.textContent = device.status.charAt(0).toUpperCase() + device.status.slice(1);
                                            
                                            // Add a subtle animation to show the change
                                            badge.style.transition = 'all 0.3s ease';
                                            badge.style.transform = 'scale(1.1)';
                                            setTimeout(() => {
                                                badge.style.transform = 'scale(1)';
                                            }, 300);
                                        } else {
                                            // Even if status is the same, ensure the badge is correct
                                            const currentClass = badge.className;
                                            const expectedClass = 'badge device-status-badge rounded-pill ' + 
                                                (device.status === 'online' ? 'bg-success' : 'bg-danger');
                                            if (!currentClass.includes(device.status === 'online' ? 'bg-success' : 'bg-danger')) {
                                                badge.className = expectedClass;
                                                badge.setAttribute('data-status', device.status);
                                            }
                                        }
                                    } else {
                                        console.warn('Badge not found for device:', device.name);
                                    }
                                } else {
                                    console.warn('Device item not found for:', device.name);
                                }
                            });
                        } else {
                            console.warn('Status list or devices not found');
                        }
                    } else {
                        console.error('API returned success: false', data);
                    }
                })
                .catch(error => {
                    console.error('Error fetching device statuses:', error);
                    if (lastUpdatedText) {
                        lastUpdatedText.textContent = 'Error: ' + error.message;
                    }
                })
                .finally(() => {
                    isPolling = false;
                    // Hide spinner
                    if (refreshSpinner) {
                        refreshSpinner.style.display = 'none';
                    }
                    // Update last updated time
                    updateLastUpdatedTime();
                });
            }

            // Manual refresh button
            if (manualRefreshBtn) {
                manualRefreshBtn.addEventListener('click', function() {
                    this.querySelector('i').classList.add('fa-spin');
                    updateDeviceStatuses(true);
                    setTimeout(() => {
                        this.querySelector('i').classList.remove('fa-spin');
                    }, 1000);
                });
            }

            // Start polling when page loads
            function startPolling() {
                console.log('Starting auto-refresh polling...');
                updateDeviceStatuses(false); // Initial update without spinner
                pollTimer = setInterval(() => {
                    console.log('Auto-refresh tick');
                    updateDeviceStatuses(false);
                }, pollInterval);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    console.log('DOM loaded, starting polling');
                    startPolling();
                });
            } else {
                console.log('DOM already loaded, starting polling immediately');
                startPolling();
            }

            // Stop polling when page is hidden (to save resources)
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                } else {
                    if (!pollTimer) {
                        console.log('Page visible again, restarting polling');
                        updateDeviceStatuses(false); // Immediate update when page becomes visible
                        pollTimer = setInterval(() => updateDeviceStatuses(false), pollInterval);
                    }
                }
            });

            // Clean up on page unload
            window.addEventListener('beforeunload', function() {
                if (pollTimer) {
                    clearInterval(pollTimer);
                }
            });
        })();
    </script>
</body>
</html> 