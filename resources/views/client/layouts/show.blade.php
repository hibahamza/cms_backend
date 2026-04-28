@extends('layouts.client')

@section('title', 'Layout details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Layout details</h3>
                    <div>
                        <a href="{{ route('client.layouts.edit', $layout) }}" class="btn btn-primary me-2">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('client.layouts.index') }}" class="btn btn-secondary">
                            Back to layouts
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $config = $layout->template_data ?? [];
                        $resolution = $config['resolution'] ?? (($layout->width && $layout->height) ? $layout->width . 'x' . $layout->height : '—');
                        $locationName = $layout->location->name ?? ($config['location_name'] ?? null);
                        $screenPower = $config['screen_power'] ?? 'always_on';
                    @endphp

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Name:</strong>
                                <div>{{ $layout->name }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <div>
                                    <span class="badge bg-{{ $layout->is_active ? 'success' : 'secondary' }}">
                                        {{ $layout->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Resolution:</strong>
                                <div>{{ $resolution }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Location:</strong>
                                <div>{{ $locationName ?? '—' }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>Screen power:</strong>
                                <div>{{ $screenPower }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>Created at:</strong>
                                <div>{{ $layout->created_at?->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


