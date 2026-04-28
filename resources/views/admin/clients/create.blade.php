@extends('admin.layouts.app')

@section('title', 'Add New Client')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@section('admin_content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fas fa-user-plus me-2 text-primary"></i>Add New Client</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.clients.store') }}" method="POST">
                    @csrf
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle text-primary me-1"></i>
                        Please fill the required fields. Password will be generated automatically.
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="fw-semibold">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required>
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
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g., +1 555 123 4567" required>
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_name" class="fw-semibold">Company Name</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="Company Pvt. Ltd.">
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
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="City, Country" required>
                                @error('location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_address" class="fw-semibold">Company Address</label>
                                <input type="text" class="form-control @error('company_address') is-invalid @enderror" id="company_address" name="company_address" value="{{ old('company_address') }}" placeholder="Street, City, ZIP">
                                @error('company_address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_website" class="fw-semibold">Company Website</label>
                                <input type="url" class="form-control @error('company_website') is-invalid @enderror" id="company_website" name="company_website" value="{{ old('company_website') }}" placeholder="https://example.com">
                                @error('company_website')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expires_at" class="fw-semibold">Subscription Expiry Date</label>
                                <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at', now()->addDays(365)->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}">
                                <small class="form-text text-muted">Default: 365 days from today</small>
                                @error('expires_at')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="fw-semibold">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-center">
                        <i class="fas fa-key me-2"></i>
                        Password will be system-generated and shown after creation.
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
                                    <div class="input-group mb-2 mac-item">
                                        <span class="input-group-text"><i class="fas fa-microchip"></i></span>
                                        <input type="text" name="mac_addresses[0][mac]" class="form-control" placeholder="AA:BB:CC:DD:EE:FF">
                                        <input type="text" name="mac_addresses[0][device_name]" class="form-control" placeholder="Device Name">
                                        <input type="text" name="mac_addresses[0][location]" class="form-control" placeholder="Location">
                                        <input type="text" name="mac_addresses[0][hardware_model]" class="form-control" placeholder="Hardware model">
                                        <input type="text" name="mac_addresses[0][software_version]" class="form-control" placeholder="Software version">
                                        <button type="button" class="btn btn-outline-secondary" onclick="addMacField()"><i class="fas fa-plus me-1"></i>Add more</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-light me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Create Client</button>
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
</script>
@endsection