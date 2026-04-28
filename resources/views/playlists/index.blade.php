@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Playlists</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPlaylistModal">
        Create Playlist
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Display Duration</th>
                        <th>Media Count</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($playlists as $playlist)
                    <tr>
                        <td>{{ $playlist->name }}</td>
                        <td>{{ $playlist->display_duration }}s</td>
                        <td>{{ $playlist->media->count() }}</td>
                        <td>
                            <span class="badge bg-{{ $playlist->is_active ? 'success' : 'warning' }}">
                                {{ $playlist->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('playlists.edit', $playlist) }}" class="btn btn-sm btn-primary">Edit</a>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#assignModal{{ $playlist->id }}">
                                    Assign
                                </button>
                                <form action="{{ route('playlists.destroy', $playlist) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Playlist Modal -->
<div class="modal fade" id="createPlaylistModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Playlist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('playlists.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="display_duration" class="form-label">Display Duration (seconds)</label>
                        <input type="number" class="form-control" id="display_duration" name="display_duration" value="10" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Modal for each playlist -->
@foreach($playlists as $playlist)
<div class="modal fade" id="assignModal{{ $playlist->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Playlist: {{ $playlist->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('playlists.assign', $playlist) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Devices</label>
                        @foreach($devices as $device)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="devices[]" value="{{ $device->id }}" id="device{{ $device->id }}_{{ $playlist->id }}">
                            <label class="form-check-label" for="device{{ $device->id }}_{{ $playlist->id }}">
                                {{ $device->name }} ({{ $device->device_id }})
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection 