@extends('layouts.client')

@section('title', 'Edit Media: ' . $media->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Media: {{ $media->title }}</h3>
                    <a href="{{ route('client.media.show', $media) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Media
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('client.media.update', $media) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Media Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $media->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_4k" name="is_4k" {{ old('is_4k', $media->is_4k) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_4k">
                                            4K Quality
                                        </label>
                                    </div>
                                    <div class="form-text">Check if this media supports 4K resolution</div>
                                </div>

                                <div class="mb-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Current File</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-1"><strong>{{ $media->file_name }}</strong></p>
                                            <small class="text-muted">
                                                {{ ucfirst($media->file_type) }} • 
                                                {{ number_format($media->file_size / 1024 / 1024, 2) }} MB
                                            </small>
                                            <br>
                                            <small class="text-muted">Uploaded: {{ $media->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('client.media.show', $media) }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Media
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
