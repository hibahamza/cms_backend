@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2>Location Details</h2>
        </div>
        <div class="col text-end">
            <div class="btn-group">
                <a href="{{ route('locations.edit', $location) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('locations.destroy', $location) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this location?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title">{{ $location->name }}</h5>
                    <p class="card-text">
                        <strong>Address:</strong><br>
                        {{ $location->address }}<br>
                        {{ $location->city }}, {{ $location->state }} {{ $location->postal_code }}<br>
                        {{ $location->country }}
                    </p>
                </div>
                <div class="col-md-6">
                    @if($location->latitude && $location->longitude)
                        <div class="map-container" style="height: 200px; background-color: #f8f9fa;">
                            <!-- Map will be displayed here -->
                            <p class="text-center mt-5">
                                <i class="fas fa-map-marker-alt fa-3x text-primary"></i><br>
                                Coordinates: {{ $location->latitude }}, {{ $location->longitude }}
                            </p>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No coordinates available for this location.
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('locations.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Locations
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 