@extends('layouts.client')

@section('title', 'Edit Playlist: ' . $playlist->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Playlist: {{ $playlist->name }}</h3>
                    <a href="{{ route('client.playlists.show', $playlist) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Playlist
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.playlists.update', $playlist) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Playlist Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $playlist->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $playlist->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="playlist_group_id" class="form-label">Playlist Group</label>
                                    <select class="form-select @error('playlist_group_id') is-invalid @enderror" id="playlist_group_id" name="playlist_group_id">
                                        <option value="">Select a group (optional)</option>
                                        @if(isset($playlistGroups))
                                            @foreach($playlistGroups as $group)
                                                <option value="{{ $group->id }}" {{ old('playlist_group_id', $playlist->playlist_group_id) == $group->id ? 'selected' : '' }}>
                                                    {{ $group->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('playlist_group_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Playlist Settings</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="display_duration" class="form-label">Display Duration (seconds)</label>
                                            <input type="number" class="form-control @error('display_duration') is-invalid @enderror" id="display_duration" name="display_duration" value="{{ old('display_duration', $playlist->display_duration) }}" min="1" max="300">
                                            @error('display_duration')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="transition_duration" class="form-label">Transition Duration (seconds)</label>
                                            <input type="number" class="form-control @error('transition_duration') is-invalid @enderror" id="transition_duration" name="transition_duration" value="{{ old('transition_duration', $playlist->transition_duration) }}" min="0" max="10">
                                            @error('transition_duration')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $playlist->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Active Playlist
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="auto_play" name="auto_play" {{ old('auto_play', $playlist->auto_play) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="auto_play">
                                                    Auto Play
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="loop_playlist" name="loop_playlist" {{ old('loop_playlist', $playlist->loop_playlist) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="loop_playlist">
                                                    Loop Playlist
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('client.playlists.show', $playlist) }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Playlist
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

