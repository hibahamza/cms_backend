@extends('admin.layouts.app')

@section('title', 'Edit Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('admin_content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fas fa-user-edit me-2 text-primary"></i>Edit Client</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.clients.update', $client) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="fw-semibold">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $client->name) }}" placeholder="Enter full name" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $client->email) }}" placeholder="name@company.com" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="fw-semibold">Contact <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $client->phone) }}" placeholder="e.g., +1 555 123 4567" required>
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_name" class="fw-semibold">Company Name</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name', $client->company_name) }}" placeholder="Company Pvt. Ltd.">
                                @error('company_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location" class="fw-semibold">Location <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $client->location) }}" placeholder="City, Country" required>
                                @error('location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_address" class="fw-semibold">Company Address</label>
                                <input type="text" class="form-control @error('company_address') is-invalid @enderror" id="company_address" name="company_address" value="{{ old('company_address', $client->company_address) }}" placeholder="Street, City, ZIP">
                                @error('company_address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_website" class="fw-semibold">Company Website</label>
                                <input type="url" class="form-control @error('company_website') is-invalid @enderror" id="company_website" name="company_website" value="{{ old('company_website', $client->company_website) }}" placeholder="https://example.com">
                                @error('company_website')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="fw-semibold">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="active" {{ old('status', $client->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $client->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expires_at" class="fw-semibold">Subscription Expiry Date</label>
                                <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at', $client->expires_at ? $client->expires_at->format('Y-m-d') : '') }}" min="{{ now()->format('Y-m-d') }}">
                                @if($client->expires_at)
                                    <small class="form-text text-muted">
                                        Current: {{ $client->expires_at->format('M d, Y') }} 
                                        ({{ $client->remaining_days }} days remaining)
                                    </small>
                                @endif
                                @error('expires_at')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="fw-semibold">Change Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave blank to keep current">
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="fw-semibold">Devices (MAC, Name, Location, Hardware, Software)</label>
                                <small class="form-text text-muted mb-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Note: Each MAC address can only be associated with one client. Duplicate MAC addresses will be automatically skipped.
                                </small>
                                <div id="mac-list">
                                    @forelse(($client->macAddresses ?? []) as $i => $mac)
                                        <div class="input-group mb-2 mac-item">
                                            <span class="input-group-text"><i class="fas fa-microchip"></i></span>
                                            <input type="text" name="mac_addresses[{{ $i }}][mac]" class="form-control" value="{{ $mac->mac_address }}" placeholder="AA:BB:CC:DD:EE:FF">
                                            <input type="text" name="mac_addresses[{{ $i }}][device_name]" class="form-control" value="{{ $mac->device_name }}" placeholder="Device Name">
                                            <input type="text" name="mac_addresses[{{ $i }}][location]" class="form-control" value="{{ $mac->location }}" placeholder="Location">
                                            <input type="text" name="mac_addresses[{{ $i }}][hardware_model]" class="form-control" value="{{ $mac->hardware_model }}" placeholder="Hardware model">
                                            <input type="text" name="mac_addresses[{{ $i }}][software_version]" class="form-control" value="{{ $mac->software_version }}" placeholder="Software version">
                                            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i> Remove</button>
                                        </div>
                                    @empty
                                        <div class="input-group mb-2 mac-item">
                                            <span class="input-group-text"><i class="fas fa-microchip"></i></span>
                                            <input type="text" name="mac_addresses[0][mac]" class="form-control" placeholder="AA:BB:CC:DD:EE:FF">
                                            <input type="text" name="mac_addresses[0][device_name]" class="form-control" placeholder="Device Name">
                                            <input type="text" name="mac_addresses[0][location]" class="form-control" placeholder="Location">
                                            <input type="text" name="mac_addresses[0][hardware_model]" class="form-control" placeholder="Hardware model">
                                            <input type="text" name="mac_addresses[0][software_version]" class="form-control" placeholder="Software version">
                                            <button type="button" class="btn btn-outline-secondary" onclick="addMacField()"><i class="fas fa-plus me-1"></i>Add more</button>
                                        </div>
                                    @endforelse
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addMacField()"><i class="fas fa-plus me-1"></i>Add MAC</button>
                            </div>
                        </div>
                    </div>

                    <!-- Pendrive Management Section -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-usb me-2"></i>Pendrive Management
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="pendrive_enabled" class="fw-semibold">Enable Pendrive</label>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="pendrive_enabled" name="pendrive_enabled" value="1" {{ old('pendrive_enabled', $client->pendrive_enabled) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="pendrive_enabled">
                                                        Enable pendrive media playback
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="fw-semibold">Pendrive Status</label>
                                                <div class="mt-2">
                                                    @if($client->pendrive_enabled && $client->pendrive_path)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle me-1"></i>Enabled
                                                        </span>
                                                        @if($client->pendrive_last_scan)
                                                            <small class="text-muted ms-2">
                                                                Last scan: {{ $client->pendrive_last_scan->format('M d, Y H:i') }}
                                                            </small>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-times-circle me-1"></i>Disabled
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="pendrive_path" class="fw-semibold">Pendrive Path</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control @error('pendrive_path') is-invalid @enderror" id="pendrive_path" name="pendrive_path" value="{{ old('pendrive_path', $client->pendrive_path) }}" placeholder="e.g., D:\ or /media/usb">
                                                    <button type="button" class="btn btn-outline-primary" onclick="loadAvailableDrives()">
                                                        <i class="fas fa-search me-1"></i>Scan Drives
                                                    </button>
                                                </div>
                                                <small class="form-text text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Enter the full path to the pendrive directory (e.g., D:\ for Windows or /media/usb for Linux)
                                                </small>
                                                @error('pendrive_path')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="fw-semibold">Actions</label>
                                                <div class="d-grid gap-2">
                                                    <button type="button" class="btn btn-success btn-sm" onclick="scanPendrive({{ $client->id }})">
                                                        <i class="fas fa-sync me-1"></i>Scan Media
                                                    </button>
                                                    <button type="button" class="btn btn-info btn-sm" onclick="togglePendrive({{ $client->id }})">
                                                        <i class="fas fa-toggle-on me-1"></i>Toggle Status
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Available Drives -->
                                    <div id="available-drives" class="mt-3" style="display: none;">
                                        <h6>Available Drives:</h6>
                                        <div id="drives-list" class="row"></div>
                                    </div>

                                    <!-- Pendrive Media Info -->
                                    @if($client->pendrive_enabled && $client->pendrive_path)
                                        <div class="mt-3">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <strong>Pendrive Info:</strong>
                                                <ul class="mb-0 mt-2">
                                                    <li><strong>Path:</strong> {{ $client->pendrive_path }}</li>
                                                    <li><strong>Status:</strong> {{ $client->pendrive_enabled ? 'Enabled' : 'Disabled' }}</li>
                                                    @if($client->pendrive_last_scan)
                                                        <li><strong>Last Scan:</strong> {{ $client->pendrive_last_scan->format('M d, Y H:i') }}</li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-light me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function addMacField() {
    const container = document.getElementById('mac-list');
    const div = document.createElement('div');
    div.className = 'input-group mb-2 mac-item';
    const index = container.querySelectorAll('.mac-item').length;
    div.innerHTML = `
        <span class=\"input-group-text\"><i class=\"fas fa-microchip\"></i></span>
        <input type=\"text\" name=\"mac_addresses[${index}][mac]\" class=\"form-control\" placeholder=\"AA:BB:CC:DD:EE:FF\">\n        <input type=\"text\" name=\"mac_addresses[${index}][device_name]\" class=\"form-control\" placeholder=\"Device Name\">\n        <input type=\"text\" name=\"mac_addresses[${index}][location]\" class=\"form-control\" placeholder=\"Location\">\n        <input type=\"text\" name=\"mac_addresses[${index}][hardware_model]\" class=\"form-control\" placeholder=\"Hardware model\">\n        <input type=\"text\" name=\"mac_addresses[${index}][software_version]\" class=\"form-control\" placeholder=\"Software version\">\n        <button type=\"button\" class=\"btn btn-outline-danger\" onclick=\"this.parentElement.remove()\"><i class=\"fas fa-times\"></i> Remove</button>
    `;
    container.appendChild(div);
}

// Pendrive Management Functions
function loadAvailableDrives() {
    fetch('{{ route("admin.pendrive.drives") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAvailableDrives(data.drives);
            } else {
                alert('Failed to load available drives');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading available drives');
        });
}

function displayAvailableDrives(drives) {
    const container = document.getElementById('drives-list');
    const drivesContainer = document.getElementById('available-drives');
    
    if (drives.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-muted">No drives found</p></div>';
    } else {
        container.innerHTML = '';
        drives.forEach(drive => {
            const driveDiv = document.createElement('div');
            driveDiv.className = 'col-md-4 mb-2';
            driveDiv.innerHTML = `
                <div class="card border-primary">
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1">${drive.label}</h6>
                        <p class="card-text small text-muted mb-2">${drive.path}</p>
                        <button type="button" class="btn btn-primary btn-sm" onclick="selectDrive('${drive.path}')">
                            <i class="fas fa-check me-1"></i>Select
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(driveDiv);
        });
    }
    
    drivesContainer.style.display = 'block';
}

function selectDrive(path) {
    document.getElementById('pendrive_path').value = path;
    document.getElementById('available-drives').style.display = 'none';
}

function scanPendrive(clientId) {
    const pendrivePath = document.getElementById('pendrive_path').value;
    const enabled = document.getElementById('pendrive_enabled').checked;
    
    if (!pendrivePath.trim()) {
        alert('Please enter a pendrive path first');
        return;
    }
    
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Scanning...';
    button.disabled = true;
    
    fetch(`/admin/clients/${clientId}/pendrive/scan`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            pendrive_path: pendrivePath,
            enable: enabled
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Pendrive scanned successfully! Found ${data.media_count} media files.`);
            location.reload(); // Reload to show updated status
        } else {
            alert('Failed to scan pendrive: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error scanning pendrive');
    })
    .finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function togglePendrive(clientId) {
    const enabled = document.getElementById('pendrive_enabled').checked;
    
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';
    button.disabled = true;
    
    fetch(`/admin/clients/${clientId}/pendrive/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            enable: enabled
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); // Reload to show updated status
        } else {
            alert('Failed to toggle pendrive: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error toggling pendrive');
    })
    .finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    });
}
</script>
@endsection


