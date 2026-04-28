@extends('layouts.client')

@section('title', 'Location details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Location details</h3>
                    <div>
                        <a href="{{ route('client.locations.edit', $location) }}" class="btn btn-primary me-2">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('client.locations.index') }}" class="btn btn-secondary">
                            Back to locations
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Name:</strong>
                                <div>{{ $location->name }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>Address:</strong>
                                <div>{{ $location->address }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>City / State / Country:</strong>
                                <div>{{ $location->city }}, {{ $location->state }}, {{ $location->country }}</div>
                            </div>
                            <div class="mb-3">
                                <strong>Postal code:</strong>
                                <div>{{ $location->postal_code }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Coordinates:</strong>
                                <div>
                                    @if($location->latitude && $location->longitude)
                                        {{ $location->latitude }}, {{ $location->longitude }}
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Contact:</strong>
                                <div>
                                    {{ $location->contact_person ?: '—' }}<br>
                                    {{ $location->contact_email ?: '' }}<br>
                                    {{ $location->contact_phone ?: '' }}
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <div>
                                    <span class="badge bg-{{ $location->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($location->status ?? 'inactive') }}
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <strong>Created at:</strong>
                                <div>{{ $location->created_at?->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>

                    @if($location->description)
                        <div class="mb-3">
                            <strong>Note:</strong>
                            <div>{{ $location->description }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


