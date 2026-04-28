@extends('layouts.client')

@section('title', 'Device: ' . $device->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <!-- Header with device name and navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">{{ $device->name }} {{ $device->device_id }}</h2>
                    <small class="text-muted">Device Details</small>
                </div>
                <div>
                    <a href="{{ route('client.devices.edit', $device) }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('client.devices.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Devices
                    </a>
                </div>
            </div>

            <!-- Two-column layout for Information and Status -->
            <div class="row">
                <!-- Information Section (Left) -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Information</h5>
                            <a href="{{ route('client.devices.edit', $device) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Name</label>
                                <div class="fw-bold">{{ $device->name }} {{ $device->device_id }}</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Type</label>
                                <div>Digital Signage Device</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Playlist group</label>
                                <div>
                                    <span class="text-primary">
                                        <i class="fas fa-link me-1"></i>Default Group
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Location</label>
                                <div>
                                    <span class="text-primary">
                                        <i class="fas fa-link me-1"></i>Main Office
                                    </span>
                                </div>
                            </div>

                            <!-- Collapsible Details Section -->
                            <div class="mt-4">
                                <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#deviceDetails" aria-expanded="false">
                                    <i class="fas fa-chevron-down me-1"></i>
                                    <strong>Details</strong>
                                </button>
                                <div class="collapse mt-2" id="deviceDetails">
                                    <div class="card card-body bg-light">
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="form-label fw-bold text-muted small">Resolution</label>
                                                <div>{{ $device->resolution }}</div>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fw-bold text-muted small">4K Support</label>
                                                <div>
                                                    @if($device->is_4k_supported)
                                                        <span class="badge bg-success">Yes</span>
                                                    @else
                                                        <span class="badge bg-secondary">No</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Section (Right) -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">First contact</label>
                                <div class="text-muted">{{ $device->created_at->format('M d Y g:i:s A \G\M\T') }}</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Status</label>
                                <div>
                                    @if($device->status === 'online')
                                        <span class="badge bg-success px-3 py-2">In service</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">Out of service</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Last contact</label>
                                <div>
                                    <span class="text-primary">{{ $device->updated_at->format('M d Y g:i:s A \G\M\T') }}</span>
                                    <span class="badge bg-danger ms-2">3D 21H</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Last synchronization</label>
                                <div>
                                    <span class="text-primary">{{ $device->updated_at->format('M d Y g:i:s A \G\M\T') }}</span>
                                    <span class="badge bg-danger ms-2">3D 21H</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Synchronization state</label>
                                <div>
                                    <span class="text-success">All media synchronized</span>
                                    <span class="badge bg-success ms-2">Sync</span>
                                    <i class="fas fa-sync-alt text-success ms-1"></i>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Up since</label>
                                <div>
                                    <span class="text-muted">{{ $device->created_at->format('M d Y g:i:s A \G\M\T') }}</span>
                                    <span class="badge bg-success ms-2">4D 0H</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Free storage space</label>
                                <div>
                                    <span class="text-muted">11158 MB Out of 12055 MB</span>
                                    <span class="badge bg-success ms-2">92%</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Volume</label>
                                <div class="mt-2">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Currently scheduled layout</label>
                                <div>
                                    <span class="text-primary">
                                        <i class="fas fa-link me-1"></i>Simple layout
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Currently scheduled playlist in the main zone</label>
                                <div>
                                    <span class="text-primary">
                                        <i class="fas fa-link me-1"></i>Fallback playlist
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Last displayed file</label>
                                <div class="text-muted small">CLOUD/fallbackplaylist34/002Screen Recording 2025-07-22 at 12.36.27 PM.mov</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}

.form-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.progress {
    border-radius: 4px;
}

.progress-bar {
    border-radius: 4px;
}

.btn-link {
    color: #5a5c69;
}

.btn-link:hover {
    color: #3a3b45;
}
</style>
@endsection
