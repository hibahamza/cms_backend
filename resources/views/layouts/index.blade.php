@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Layouts</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('layouts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Layout
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($layouts as $layout)
                            <tr>
                                <td>{{ $layout->name }}</td>
                                <td>{{ Str::limit($layout->description, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $layout->is_active ? 'success' : 'danger' }}">
                                        {{ $layout->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $layout->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('layouts.show', $layout) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('layouts.edit', $layout) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('layouts.destroy', $layout) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this layout?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No layouts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $layouts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 