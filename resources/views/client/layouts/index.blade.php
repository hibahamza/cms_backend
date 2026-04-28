@extends('layouts.client')

@section('title', 'Layouts')

@section('content')
<div class="container-fluid">
    {{-- Filter row --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Filter layouts</h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <label for="filter_name" class="form-label">Name</label>
                            <input type="text" id="filter_name" name="name" value="{{ request('name') }}" class="form-control" placeholder="Search by name">
                        </div>
                        <div class="col-md-4">
                            <label for="filter_resolution" class="form-label">Resolution</label>
                            <select id="filter_resolution" name="resolution" class="form-select">
                                <option value="">All</option>
                                <option value="1920x1080" {{ request('resolution') === '1920x1080' ? 'selected' : '' }}>FullHD landscape (1920 x 1080)</option>
                                <option value="1080x1920" {{ request('resolution') === '1080x1920' ? 'selected' : '' }}>FullHD portrait (1080 x 1920)</option>
                                <option value="3840x2160" {{ request('resolution') === '3840x2160' ? 'selected' : '' }}>4K landscape (3840 x 2160)</option>
                                <option value="2160x3840" {{ request('resolution') === '2160x3840' ? 'selected' : '' }}>4K portrait (2160 x 3840)</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="d-flex w-100 justify-content-end">
                                <button type="submit" class="btn btn-primary me-2">Filter</button>
                                <a href="{{ route('client.layouts.index') }}" class="btn btn-secondary">Clear</a>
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
                    <h3 class="card-title mb-0">List of layouts</h3>
                    <a href="{{ route('client.layouts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add new layout
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($layouts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Location</th>
                                        <th>Resolution</th>
                                        <th>Status</th>
                                        <th class="text-end">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($layouts as $layout)
                                        @php
                                            $config = $layout->template_data ?? [];
                                            $resolution = $config['resolution'] ?? (($layout->width && $layout->height) ? $layout->width . 'x' . $layout->height : '—');
                                            $locationName = $layout->location->name ?? ($config['location_name'] ?? ($config['location_id'] ?? '—'));
                                        @endphp
                                        <tr>
                                            <td>{{ $layout->name }}</td>
                                            <td>{{ $locationName ?: '—' }}</td>
                                            <td>{{ $resolution }}</td>
                                            <td>
                                                <span class="badge bg-{{ $layout->is_active ? 'success' : 'secondary' }}">
                                                    {{ $layout->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('client.layouts.show', $layout) }}" class="btn btn-sm btn-primary">Details</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $layouts->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-th-large fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No layouts found</h5>
                            <p class="text-muted">Create your first layout using the button above.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
