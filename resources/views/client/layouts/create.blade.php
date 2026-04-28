@extends('layouts.client')

@section('title', 'Add Layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Add new layout</h3>
                    <a href="{{ route('client.layouts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to layouts
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.layouts.store') }}" method="POST" id="layoutForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Client</label>
                                    <input type="text" class="form-control" value="{{ Auth::guard('client')->user()->company_name }}" disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="location_id" class="form-label">Location</label>
                                    <select class="form-select" id="location_id" name="location_id">
                                        <option value="">Select location</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="resolution_preset" class="form-label">Resolution <span class="text-danger">*</span></label>
                                    <select class="form-select" id="resolution_preset">
                                        <option value="custom">Custom</option>
                                        <option value="1920x1080" selected>FullHD landscape (1920 x 1080)</option>
                                        <option value="1080x1920">FullHD portrait (1080 x 1920)</option>
                                        <option value="3840x2160">4K landscape (3840 x 2160)</option>
                                        <option value="2160x3840">4K portrait (2160 x 3840)</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="width" class="form-label">Width (px) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('width') is-invalid @enderror" id="width" name="width" value="{{ old('width', 1920) }}" required>
                                            @error('width')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="height" class="form-label">Height (px) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('height') is-invalid @enderror" id="height" name="height" value="{{ old('height', 1080) }}" required>
                                            @error('height')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="screen_power" class="form-label">Screen power</label>
                                    <select class="form-select" id="screen_power">
                                        <option value="always_on" selected>Always on</option>
                                        <option value="06-22">06:00 - 22:00</option>
                                        <option value="office_hours">Office hours</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="background_color" id="background_color" value="#000000">
                        <input type="hidden" name="template_data" id="template_data">

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('client.layouts.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const resolutionMap = {
            '1920x1080': { w: 1920, h: 1080 },
            '1080x1920': { w: 1080, h: 1920 },
            '3840x2160': { w: 3840, h: 2160 },
            '2160x3840': { w: 2160, h: 3840 }
        };

        const resolutionSelect = document.getElementById('resolution_preset');
        const widthInput = document.getElementById('width');
        const heightInput = document.getElementById('height');
        const locationSelect = document.getElementById('location_id');
        const screenPowerSelect = document.getElementById('screen_power');
        const templateInput = document.getElementById('template_data');
        const form = document.getElementById('layoutForm');

        resolutionSelect.addEventListener('change', () => {
            const value = resolutionSelect.value;
            if (resolutionMap[value]) {
                widthInput.value = resolutionMap[value].w;
                heightInput.value = resolutionMap[value].h;
            }
        });

        form.addEventListener('submit', () => {
            const selectedLocationText = locationSelect && locationSelect.selectedIndex > 0
                ? locationSelect.options[locationSelect.selectedIndex].text
                : null;
            const data = {
                resolution: resolutionSelect.value,
                width: parseInt(widthInput.value, 10) || null,
                height: parseInt(heightInput.value, 10) || null,
                location_id: locationSelect.value || null,
                location_name: selectedLocationText,
                screen_power: screenPowerSelect.value
            };
            templateInput.value = JSON.stringify(data);
        });
    })();
</script>
@endsection


