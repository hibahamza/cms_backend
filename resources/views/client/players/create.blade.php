@extends('layouts.client')

@section('title', 'Add Player')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Add New Player</h3>
                    <a href="{{ route('client.players.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Players
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.players.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Player Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="mac_address" class="form-label">MAC Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mac_address') is-invalid @enderror" id="mac_address" name="mac_address" value="{{ old('mac_address') }}" placeholder="00:11:22:33:44:55" required>
                                    @error('mac_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="player_type" class="form-label">Player Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('player_type') is-invalid @enderror" id="player_type" name="player_type" required>
                                        <option value="">Select player type</option>
                                        <option value="Digital Signage" {{ old('player_type') == 'Digital Signage' ? 'selected' : '' }}>Digital Signage</option>
                                        <option value="Kiosk" {{ old('player_type') == 'Kiosk' ? 'selected' : '' }}>Kiosk</option>
                                        <option value="Interactive Display" {{ old('player_type') == 'Interactive Display' ? 'selected' : '' }}>Interactive Display</option>
                                        <option value="Video Wall" {{ old('player_type') == 'Video Wall' ? 'selected' : '' }}>Video Wall</option>
                                    </select>
                                    @error('player_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="software_version" class="form-label">Software Version</label>
                                    <input type="text" class="form-control @error('software_version') is-invalid @enderror" id="software_version" name="software_version" value="{{ old('software_version') }}" placeholder="e.g., 1.0.0">
                                    @error('software_version')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="hardware_model" class="form-label">Hardware Model</label>
                                    <input type="text" class="form-control @error('hardware_model') is-invalid @enderror" id="hardware_model" name="hardware_model" value="{{ old('hardware_model') }}" placeholder="e.g., Model XYZ">
                                    @error('hardware_model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('client.players.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Add Player
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
