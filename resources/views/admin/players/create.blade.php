@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">Add New Player</h3>
                    <a href="{{ route('admin.players.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Error!</strong> Please check the form and fix the following issues:<br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.players.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mac_address" class="form-label">MAC Address <span class="text-danger">*</span></label>
                                    <input type="text" name="mac_address" id="mac_address" class="form-control @error('mac_address') is-invalid @enderror" value="{{ old('mac_address') }}" required placeholder="XX:XX:XX:XX:XX:XX">
                                    @error('mac_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="player_type" class="form-label">Player Type <span class="text-danger">*</span></label>
                                    <select name="player_type" id="player_type" class="form-select @error('player_type') is-invalid @enderror" required>
                                        <option value="">Select Player Type</option>
                                        <option value="Android" {{ old('player_type') == 'Android' ? 'selected' : '' }}>Android</option>
                                        <option value="Windows" {{ old('player_type') == 'Windows' ? 'selected' : '' }}>Windows</option>
                                        <option value="Raspberry Pi" {{ old('player_type') == 'Raspberry Pi' ? 'selected' : '' }}>Raspberry Pi</option>
                                        <option value="Linux" {{ old('player_type') == 'Linux' ? 'selected' : '' }}>Linux</option>
                                        <option value="Other" {{ old('player_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('player_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="software_version" class="form-label">Software Version</label>
                                    <input type="text" name="software_version" id="software_version" class="form-control @error('software_version') is-invalid @enderror" value="{{ old('software_version') }}">
                                    @error('software_version')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hardware_model" class="form-label">Hardware Model</label>
                                    <input type="text" name="hardware_model" id="hardware_model" class="form-control @error('hardware_model') is-invalid @enderror" value="{{ old('hardware_model') }}">
                                    @error('hardware_model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Player
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 