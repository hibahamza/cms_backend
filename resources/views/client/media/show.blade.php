@extends('layouts.client')

@section('title', 'Media: ' . $media->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">{{ $media->title }}</h3>
                        @if($media->description)
                            <small class="text-muted">{{ $media->description }}</small>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('client.media.edit', $media) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('client.media.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Media Manager
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="media-preview mb-4">
                                @if($media->file_type === 'image')
                                    <img src="{{ Storage::url($media->file_path) }}" alt="{{ $media->title }}" class="img-fluid rounded" style="max-height: 400px;">
                                @elseif($media->file_type === 'video')
                                    <video controls class="w-100 rounded" style="max-height: 400px;">
                                        <source src="{{ Storage::url($media->file_path) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @elseif($media->file_type === 'audio')
                                    <div class="text-center p-4 bg-light rounded">
                                        <i class="fas fa-music fa-3x text-muted mb-3"></i>
                                        <p class="mb-3">{{ $media->title }}</p>
                                        <audio controls class="w-100">
                                            <source src="{{ Storage::url($media->file_path) }}" type="audio/mpeg">
                                            Your browser does not support the audio element.
                                        </audio>
                                    </div>
                                @else
                                    <div class="text-center p-4 bg-light rounded">
                                        <i class="fas fa-file fa-3x text-muted mb-3"></i>
                                        <p class="mb-3">{{ $media->title }}</p>
                                        <a href="{{ Storage::url($media->file_path) }}" class="btn btn-primary" download>
                                            <i class="fas fa-download me-2"></i>Download File
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h5>Media Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Title:</strong></td>
                                    <td>{{ $media->title }}</td>
                                </tr>
                                <tr>
                                    <td><strong>File Type:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($media->file_type) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>File Size:</strong></td>
                                    <td>{{ number_format($media->file_size / 1024 / 1024, 2) }} MB</td>
                                </tr>
                                <tr>
                                    <td><strong>4K Support:</strong></td>
                                    <td>
                                        @if($media->is_4k)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($media->resolution)
                                <tr>
                                    <td><strong>Resolution:</strong></td>
                                    <td>{{ $media->resolution }}</td>
                                </tr>
                                @endif
                                @if($media->duration)
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>{{ $media->duration }} seconds</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $media->created_at->format('M d, Y \a\t H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated:</strong></td>
                                    <td>{{ $media->updated_at->format('M d, Y \a\t H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
