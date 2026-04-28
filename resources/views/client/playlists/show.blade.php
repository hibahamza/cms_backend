@extends('layouts.client')

@section('title', 'Playlist: ' . $playlist->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">{{ $playlist->name }}</h3>
                        @if($playlist->description)
                            <small class="text-muted">{{ $playlist->description }}</small>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('client.playlists.edit', $playlist) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('client.playlists.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Playlists
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Playlist Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $playlist->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $playlist->description ?: 'No description' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Group:</strong></td>
                                    <td>
                                        @if($playlist->playlistGroup)
                                            <span class="badge" style="background-color: {{ $playlist->playlistGroup->color }}; color: white;">
                                                {{ $playlist->playlistGroup->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">No group assigned</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Display Duration:</strong></td>
                                    <td>{{ $playlist->display_duration }} seconds</td>
                                </tr>
                                <tr>
                                    <td><strong>Transition Duration:</strong></td>
                                    <td>{{ $playlist->transition_duration }} seconds</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($playlist->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Auto Play:</strong></td>
                                    <td>
                                        @if($playlist->auto_play)
                                            <span class="badge bg-info">Enabled</span>
                                        @else
                                            <span class="badge bg-secondary">Disabled</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Loop Playlist:</strong></td>
                                    <td>
                                        @if($playlist->loop_playlist)
                                            <span class="badge bg-info">Enabled</span>
                                        @else
                                            <span class="badge bg-secondary">Disabled</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $playlist->created_at->format('M d, Y \a\t H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated:</strong></td>
                                    <td>{{ $playlist->updated_at->format('M d, Y \a\t H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Media Items</h6>
                                </div>
                                <div class="card-body">
                                    @if(isset($availableMedia) && $availableMedia->count() > 0)
                                        <p class="text-muted">Available Media ({{ $availableMedia->count() }} items)</p>
                                        <div class="mb-3">
                                            <select class="form-select" id="mediaSelect">
                                                <option value="">Select media to add</option>
                                                @foreach($availableMedia as $media)
                                                    <option value="{{ $media->id }}">{{ $media->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary" onclick="addMediaToPlaylist()">
                                            <i class="fas fa-plus me-1"></i>Add Media
                                        </button>
                                    @else
                                        <p class="text-muted">No media available to add.</p>
                                    @endif
                                </div>
                            </div>

                            @if(isset($devices) && $devices->count() > 0)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Assign to Device</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('client.playlists.assign', $playlist) }}" method="POST" id="assignForm">
                                        @csrf
                                        <div class="mb-3">
                                            <select name="device_id" class="form-select" required>
                                                <option value="">Select device</option>
                                                @foreach($devices as $device)
                                                    <option value="{{ $device->id }}">{{ $device->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="priority" class="form-label">Priority</label>
                                            <input type="number" name="priority" class="form-control" value="1" min="1" max="10">
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-link me-1"></i>Assign
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function addMediaToPlaylist() {
    const mediaId = document.getElementById('mediaSelect').value;
    if (!mediaId) {
        alert('Please select media to add');
        return;
    }

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('media_id', mediaId);

    fetch('{{ route("client.playlists.addMedia", $playlist) }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Media added successfully');
            location.reload();
        } else {
            alert('Error adding media: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding media');
    });
}
</script>
@endsection

