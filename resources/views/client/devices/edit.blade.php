@extends('layouts.client')

@section('title', 'Edit Device: ' . $device->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Device: {{ $device->name }}</h3>
                    <a href="{{ route('client.devices.show', $device) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Device
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.devices.update', $device) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Device Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $device->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="device_id" class="form-label">Device ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('device_id') is-invalid @enderror" id="device_id" name="device_id" value="{{ old('device_id', $device->device_id) }}" required>
                                    <div class="form-text">Unique identifier for this device</div>
                                    @error('device_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="resolution" class="form-label">Resolution <span class="text-danger">*</span></label>
                                    <select class="form-select @error('resolution') is-invalid @enderror" id="resolution" name="resolution" required>
                                        <option value="">Select Resolution</option>
                                        <option value="1920x1080" {{ old('resolution', $device->resolution) == '1920x1080' ? 'selected' : '' }}>1920x1080 (Full HD)</option>
                                        <option value="3840x2160" {{ old('resolution', $device->resolution) == '3840x2160' ? 'selected' : '' }}>3840x2160 (4K UHD)</option>
                                        <option value="2560x1440" {{ old('resolution', $device->resolution) == '2560x1440' ? 'selected' : '' }}>2560x1440 (2K)</option>
                                        <option value="1366x768" {{ old('resolution', $device->resolution) == '1366x768' ? 'selected' : '' }}>1366x768 (HD)</option>
                                        <option value="1280x720" {{ old('resolution', $device->resolution) == '1280x720' ? 'selected' : '' }}>1280x720 (HD Ready)</option>
                                        <option value="custom" {{ old('resolution', $device->resolution) == 'custom' ? 'selected' : '' }}>Custom</option>
                                    </select>
                                    @error('resolution')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_4k_supported" name="is_4k_supported" {{ old('is_4k_supported', $device->is_4k_supported) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_4k_supported">
                                            4K Support
                                        </label>
                                    </div>
                                    <div class="form-text">Check if this device supports 4K content</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('client.devices.show', $device) }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Device
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Custom resolution input
document.getElementById('resolution').addEventListener('change', function() {
    const customInput = document.getElementById('custom_resolution');
    if (this.value === 'custom') {
        if (!customInput) {
            const div = document.createElement('div');
            div.className = 'mb-3';
            div.innerHTML = `
                <label for="custom_resolution" class="form-label">Custom Resolution <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="custom_resolution" name="custom_resolution" placeholder="e.g., 1440x900" value="{{ old('custom_resolution', $device->resolution) }}">
                <div class="form-text">Enter resolution in format: WIDTHxHEIGHT</div>
            `;
            this.parentNode.appendChild(div);
        }
    } else {
        if (customInput) {
            customInput.parentNode.remove();
        }
    }
});

// Trigger change event if custom is selected
if (document.getElementById('resolution').value === 'custom') {
    document.getElementById('resolution').dispatchEvent(new Event('change'));
}
</script>
@endsection

