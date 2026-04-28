@extends('layouts.client')

@section('title', 'Locations')

@section('content')
<div class="container-fluid">
    {{-- Filter row --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Filter locations</h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <label for="filter_name" class="form-label">Name</label>
                            <input type="text" id="filter_name" name="name" value="{{ request('name') }}" class="form-control" placeholder="Search by name">
                        </div>
                        <div class="col-md-4">
                            <label for="filter_city" class="form-label">City</label>
                            <input type="text" id="filter_city" name="city" value="{{ request('city') }}" class="form-control" placeholder="Search by city">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-flex w-100 justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Filter</button>
                                <a href="{{ route('client.locations.index') }}" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- List row --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">List of locations</h3>
                    <a href="{{ route('client.locations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add new location
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($locations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>City</th>
                                        <th>Country</th>
                                        <th>Coordinates</th>
                                        <th>Status</th>
                                        <th class="text-end">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($locations as $location)
                                        <tr>
                                            <td>{{ $location->name }}</td>
                                            <td>{{ $location->city ?? '—' }}</td>
                                            <td>{{ $location->country ?? '—' }}</td>
                                            <td>
                                                @if($location->latitude && $location->longitude)
                                                    <small class="text-muted">
                                                        {{ $location->latitude }}, {{ $location->longitude }}
                                                    </small>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $location->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($location->status ?? 'inactive') }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('client.locations.show', $location) }}" class="btn btn-sm btn-primary">Details</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $locations->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No locations found</h5>
                            <p class="text-muted">Create your first location using the button above.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
