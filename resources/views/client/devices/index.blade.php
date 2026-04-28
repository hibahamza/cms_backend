@extends('layouts.client')

@section('title', 'Devices')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Devices</h3>
                    <a href="{{ route('client.devices.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Device
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($devices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>MAC Address</th>
                                        <th>Location</th>
                                        <th>Hardware model</th>
                                        <th>Software version</th>
                                        <th>Last contact</th>
                                        <th class="text-end">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($devices as $device)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $device->device_name ?? '—' }}</strong>
                                                    <br><small class="text-muted">{{ $device->mac_address }}</small>
                                                </div>
                                            </td>
                                            <td><code>{{ $device->mac_address }}</code></td>
                                            <td>{{ $device->location ?? '—' }}</td>
                                            <td>{{ $device->hardware_model ?? '—' }}</td>
                                            <td>{{ $device->software_version ?? '—' }}</td>
                                            <td>
                                                <small class="text-muted">{{ $device->updated_at->format('M d Y g:i A') }} GMT</small>
                                                <span class="badge bg-danger ms-2">—</span>
                                                <span class="badge bg-warning text-dark ms-1">Sync</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('client.players.show', $device->id) }}" class="btn btn-sm btn-primary">Details</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-desktop fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No devices found</h5>
                            <p class="text-muted">Devices are provisioned by Admin via MAC IDs.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
