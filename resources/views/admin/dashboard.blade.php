@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">CMS</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Admin Dashboard</h4>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card widget-flat">
                <div class="card-body">
                    <div class="float-end">
                        <i class="mdi mdi-account-group widget-icon"></i>
                    </div>
                    <h5 class="text-muted fw-normal mt-0" title="Total Clients">Total Clients</h5>
                    <h3 class="mt-3 mb-3">{{ $totalClients }}</h3>
                    <p class="mb-0 text-muted">
                        <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i> {{ $activeClients }} active</span>
                        <span class="text-nowrap">{{ $inactiveClients }} inactive</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card widget-flat">
                <div class="card-body">
                    <div class="float-end">
                        <i class="mdi mdi-devices widget-icon"></i>
                    </div>
                    <h5 class="text-muted fw-normal mt-0" title="Total Devices">Total Devices</h5>
                    <h3 class="mt-3 mb-3">{{ $totalDevices }}</h3>
                    <p class="mb-0 text-muted">
                        <span class="text-success me-2"><i class="mdi mdi-arrow-up-bold"></i> {{ $activeDevices }} online</span>
                        <span class="text-nowrap">{{ $totalDevices - $activeDevices }} offline</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card widget-flat">
                <div class="card-body">
                    <div class="float-end">
                        <i class="mdi mdi-file-multiple widget-icon"></i>
                    </div>
                    <h5 class="text-muted fw-normal mt-0" title="Total Media">Total Media</h5>
                    <h3 class="mt-3 mb-3">{{ $totalMedia }}</h3>
                    <p class="mb-0 text-muted">
                        <span class="text-info me-2"><i class="mdi mdi-arrow-up-bold"></i> Files</span>
                        <span class="text-nowrap">Across all clients</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card widget-flat">
                <div class="card-body">
                    <div class="float-end">
                        <i class="mdi mdi-usb widget-icon"></i>
                    </div>
                    <h5 class="text-muted fw-normal mt-0" title="Pendrive Clients">Pendrive Enabled</h5>
                    <h3 class="mt-3 mb-3">{{ $clientsWithPendrive }}</h3>
                    <p class="mb-0 text-muted">
                        <span class="text-warning me-2"><i class="mdi mdi-arrow-up-bold"></i> {{ $clientsWithPendrive }}</span>
                        <span class="text-nowrap">clients with USB support</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Clients -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('admin.clients.index') }}" class="dropdown-item">View All Clients</a>
                        </div>
                    </div>

                    <h4 class="header-title">Recent Clients</h4>
                    <p class="text-muted font-14 mb-3">Latest registered clients</p>

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                                @forelse($recentClients as $client)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm rounded-circle bg-light">
                                                <span class="avatar-title bg-primary text-white font-weight-bold">
                                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div class="ms-2">
                                                <h5 class="my-1 fw-normal">{{ $client->name }}</h5>
                                                <p class="text-muted mb-0">{{ $client->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $client->status === 'active' ? 'success' : 'danger' }}">
                                            {{ ucfirst($client->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">{{ $client->created_at->diffForHumans() }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No clients found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">System Status</h4>
                    <p class="text-muted font-14 mb-3">Current system information</p>

                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-muted fw-normal mb-1">Storage Usage</h5>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-{{ $storageUsage > 80 ? 'danger' : ($storageUsage > 50 ? 'warning' : 'success') }}" 
                                         style="width: {{ $storageUsage }}%"></div>
                                </div>
                                <span class="text-muted font-12">{{ $storageUsage }}% used</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-muted fw-normal mb-1">Active Connections</h5>
                                <h3 class="text-primary">{{ $activeConnections }}</h3>
                                <span class="text-muted font-12">Devices online</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-muted fw-normal mb-1">Last Backup</h5>
                                <h6 class="text-muted">{{ $lastBackup->format('M d, Y H:i') }}</h6>
                                <span class="text-muted font-12">{{ $lastBackup->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-muted fw-normal mb-1">Total Users</h5>
                                <h3 class="text-info">{{ $totalUsers }}</h3>
                                <span class="text-muted font-12">Admin users</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Quick Actions</h4>
                    <p class="text-muted font-14 mb-3">Common administrative tasks</p>

                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-rounded waves-effect waves-light mb-2 d-block">
                                <i class="mdi mdi-plus-circle me-1"></i> Add New Client
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.clients.index') }}" class="btn btn-success btn-rounded waves-effect waves-light mb-2 d-block">
                                <i class="mdi mdi-account-group me-1"></i> Manage Clients
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-info btn-rounded waves-effect waves-light mb-2 d-block">
                                <i class="mdi mdi-account me-1"></i> Manage Users
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.players.index') }}" class="btn btn-warning btn-rounded waves-effect waves-light mb-2 d-block">
                                <i class="mdi mdi-devices me-1"></i> Manage Players
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
