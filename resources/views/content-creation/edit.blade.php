@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Edit Content</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('content-creation.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Content
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('content-creation.update', $content) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $content->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content_type" class="form-label">Content Type</label>
                    <select class="form-select @error('content_type') is-invalid @enderror" id="content_type" name="content_type" required>
                        <option value="">Select Content Type</option>
                        <option value="text" {{ old('content_type', $content->content_type) == 'text' ? 'selected' : '' }}>Text</option>
                        <option value="image" {{ old('content_type', $content->content_type) == 'image' ? 'selected' : '' }}>Image</option>
                        <option value="video" {{ old('content_type', $content->content_type) == 'video' ? 'selected' : '' }}>Video</option>
                        <option value="audio" {{ old('content_type', $content->content_type) == 'audio' ? 'selected' : '' }}>Audio</option>
                    </select>
                    @error('content_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $content->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10" required>{{ old('content', $content->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $content->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Content
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 