@extends('layouts.client')

@section('title', 'Players')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Players</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($players->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th class="col-name">Name</th>
                                        <th class="col-mac">MAC Address</th>
                                        <th class="col-location">Location</th>
                                        <th class="col-model">Hardware model</th>
                                        <th class="col-version">Software version</th>
                                        <th class="col-contact">Last contact</th>
                                        <th class="col-actions text-end">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($players as $player)
                                    <tr>
                                        <td class="col-name">
                                            <div class="device-info-compact">
                                                <div class="device-name">{{ $player->device_name ?? '—' }}</div>
                                                <small class="text-muted">{{ $player->mac_address }}</small>
                                            </div>
                                        </td>
                                        <td class="col-mac"><code class="mac-compact">{{ $player->mac_address }}</code></td>
                                        <td class="col-location">{{ $player->location ?? '—' }}</td>
                                        <td class="col-model">{{ $player->hardware_model ?? '—' }}</td>
                                        <td class="col-version">{{ $player->software_version ?? '—' }}</td>
                                        <td class="col-contact">
                                            <div class="contact-info">
                                                <small class="text-muted">{{ $player->updated_at->format('M d Y g:i A') }}</small>
                                                <div class="status-badges">
                                                    <span class="badge bg-danger badge-sm">—</span>
                                                    <span class="badge bg-warning text-dark badge-sm">Sync</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-actions text-end">
                                            <a href="{{ route('client.players.show', $player->id ?? 0) }}" class="btn btn-sm btn-primary btn-compact">Details</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center">
                            {{ $players->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-desktop fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No players found</h5>
                            <p class="text-muted">Devices are provisioned by Admin via MAC IDs.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
/* Compact table styling */
.table-sm {
    font-size: 0.875rem;
}

.table th {
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.5rem 0.4rem;
    border-bottom: 2px solid #dee2e6;
    background-color: #f8f9fa;
}

.table td {
    padding: 0.5rem 0.4rem;
    vertical-align: middle;
    font-size: 0.8rem;
}

/* Column width control */
.col-name {
    width: 20%;
    min-width: 150px;
}

.col-mac {
    width: 15%;
    min-width: 120px;
}

.col-location {
    width: 15%;
    min-width: 100px;
}

.col-model {
    width: 15%;
    min-width: 100px;
}

.col-version {
    width: 15%;
    min-width: 100px;
}

.col-contact {
    width: 15%;
    min-width: 120px;
}

.col-actions {
    width: 5%;
    min-width: 80px;
}

/* Device info compact styling */
.device-info-compact {
    line-height: 1.2;
}

.device-name {
    font-weight: 600;
    font-size: 0.85rem;
    color: #2c3e50;
    margin-bottom: 2px;
}

.device-info-compact small {
    font-size: 0.7rem;
    color: #6c757d;
}

/* MAC address styling */
.mac-compact {
    font-size: 0.7rem;
    padding: 2px 4px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 3px;
}

/* Contact info styling */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.contact-info small {
    font-size: 0.7rem;
    line-height: 1.2;
}

.status-badges {
    display: flex;
    gap: 2px;
    flex-wrap: wrap;
}

.badge-sm {
    font-size: 0.6rem;
    padding: 2px 4px;
    border-radius: 3px;
}

/* Button styling */
.btn-compact {
    padding: 0.25rem 0.5rem;
    font-size: 0.7rem;
    border-radius: 4px;
}

/* Table responsive adjustments */
@media (max-width: 1200px) {
    .col-name { width: 25%; }
    .col-mac { width: 18%; }
    .col-location { width: 15%; }
    .col-model { width: 15%; }
    .col-version { width: 12%; }
    .col-contact { width: 10%; }
    .col-actions { width: 5%; }
}

@media (max-width: 992px) {
    .table {
        font-size: 0.75rem;
    }
    
    .table th,
    .table td {
        padding: 0.4rem 0.3rem;
    }
    
    .device-name {
        font-size: 0.8rem;
    }
    
    .device-info-compact small {
        font-size: 0.65rem;
    }
    
    .mac-compact {
        font-size: 0.65rem;
    }
    
    .contact-info small {
        font-size: 0.65rem;
    }
}

@media (max-width: 768px) {
    .col-name { width: 30%; }
    .col-mac { width: 20%; }
    .col-location { width: 15%; }
    .col-model { width: 15%; }
    .col-version { width: 10%; }
    .col-contact { width: 5%; }
    .col-actions { width: 5%; }
    
    .device-info-compact {
        line-height: 1.1;
    }
    
    .status-badges {
        flex-direction: column;
        gap: 1px;
    }
}
</style>
