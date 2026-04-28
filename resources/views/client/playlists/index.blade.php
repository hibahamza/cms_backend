@extends('layouts.client')

@section('title', 'Playlists')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Playlists</h3>
                    <a href="{{ route('client.playlists.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Playlist
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($playlists->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Group</th>
                                        <th>Media Count</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($playlists as $playlist)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $playlist->name }}</strong>
                                                @if($playlist->description)
                                                    <br><small class="text-muted">{{ Str::limit($playlist->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($playlist->playlistGroup)
                                                <span class="badge" style="background-color: {{ $playlist->playlistGroup->color }}; color: white;">
                                                    {{ $playlist->playlistGroup->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">No Group</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $playlist->media_count ?? 0 }} items</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $playlist->display_duration }}s</span>
                                        </td>
                                        <td>
                                            @if($playlist->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $playlist->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('client.playlists.show', $playlist) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('client.playlists.edit', $playlist) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('client.playlists.destroy', $playlist) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this playlist?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center">
                            {{ $playlists->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No playlists found</h5>
                            <p class="text-muted">Create your first playlist to get started.</p>
                            <a href="{{ route('client.playlists.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Playlist
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

