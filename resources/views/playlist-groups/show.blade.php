@extends('layouts.app')

@section('title', 'Playlist Group Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Playlist Group Details</h1>
        <div>
            <a href="{{ route('playlist-groups.edit', $playlistGroup) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('playlist-groups.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Basic Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">Name</th>
                            <td>{{ $playlistGroup->name }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $playlistGroup->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $playlistGroup->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $playlistGroup->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $playlistGroup->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Description</h5>
                    <div class="card">
                        <div class="card-body">
                            {{ $playlistGroup->description ?: 'No description provided.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">Associated Playlists</h5>
                @if($playlistGroup->playlists->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($playlistGroup->playlists as $playlist)
                                    <tr>
                                        <td>{{ $playlist->name }}</td>
                                        <td>{{ Str::limit($playlist->description, 50) }}</td>
                                        <td>
                                            <span class="badge {{ $playlist->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $playlist->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('playlists.show', $playlist) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        No playlists associated with this group.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 