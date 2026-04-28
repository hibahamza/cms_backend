@extends('layouts.app')

@section('title', 'Data Feeds')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Feeds</h1>
        <a href="{{ route('data-feeds.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Feed
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>URL</th>
                            <th>Update Interval</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeds as $feed)
                            <tr>
                                <td>{{ $feed->name }}</td>
                                <td>
                                    <span class="badge bg-info">{{ strtoupper($feed->type) }}</span>
                                </td>
                                <td>
                                    <a href="{{ $feed->url }}" target="_blank" class="text-primary">
                                        {{ Str::limit($feed->url, 30) }}
                                    </a>
                                </td>
                                <td>{{ $feed->update_interval }} minutes</td>
                                <td>
                                    @if($feed->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('data-feeds.show', $feed) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('data-feeds.edit', $feed) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('data-feeds.destroy', $feed) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feed?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No data feeds found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $feeds->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 