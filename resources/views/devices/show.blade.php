@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Device Details</span>
                    <div>
                        <a href="{{ route('devices.edit', $device) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="{{ route('devices.index') }}" class="btn btn-sm btn-secondary">Back</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Device Name:</strong></div>
                        <div class="col-md-8">{{ $device->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Device ID:</strong></div>
                        <div class="col-md-8">{{ $device->device_id }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Resolution:</strong></div>
                        <div class="col-md-8">{{ $device->resolution }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>4K Support:</strong></div>
                        <div class="col-md-8">
                            @if($device->is_4k_supported)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Status:</strong></div>
                        <div class="col-md-8">
                            @if($device->status === 'online')
                                <span class="badge bg-success">Online</span>
                            @else
                                <span class="badge bg-danger">Offline</span>
                            @endif
                        </div>
                    </div>

                    @if($device->client)
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Client:</strong></div>
                        <div class="col-md-8">{{ $device->client->name }}</div>
                    </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Created:</strong></div>
                        <div class="col-md-8">{{ $device->created_at->format('M d, Y \a\t H:i') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Last Updated:</strong></div>
                        <div class="col-md-8">{{ $device->updated_at->format('M d, Y \a\t H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
