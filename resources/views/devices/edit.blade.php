@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Device</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('devices.update', $device) }}">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Device Name</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $device->name) }}" required autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="device_id" class="col-md-4 col-form-label text-md-end">Device ID</label>

                            <div class="col-md-6">
                                <input id="device_id" type="text" class="form-control @error('device_id') is-invalid @enderror" name="device_id" value="{{ old('device_id', $device->device_id) }}" required>

                                @error('device_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="resolution" class="col-md-4 col-form-label text-md-end">Resolution</label>

                            <div class="col-md-6">
                                <select id="resolution" class="form-control @error('resolution') is-invalid @enderror" name="resolution" required>
                                    <option value="1920x1080" {{ old('resolution', $device->resolution) == '1920x1080' ? 'selected' : '' }}>1920x1080 (Full HD)</option>
                                    <option value="3840x2160" {{ old('resolution', $device->resolution) == '3840x2160' ? 'selected' : '' }}>3840x2160 (4K)</option>
                                </select>

                                @error('resolution')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_4k_supported" id="is_4k_supported" {{ old('is_4k_supported', $device->is_4k_supported) ? 'checked' : '' }}>

                                    <label class="form-check-label" for="is_4k_supported">
                                        4K Support
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Update Device
                                </button>
                                <a href="{{ route('devices.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
