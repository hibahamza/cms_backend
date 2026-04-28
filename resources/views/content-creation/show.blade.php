@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Content Details</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('content-creation.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Content
            </a>
            <a href="{{ route('content-creation.edit', $content) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Content
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title">Basic Information</h5>
                    <table class="table">
                        <tr>
                            <th>Title:</th>
                            <td>{{ $content->title }}</td>
                        </tr>
                        <tr>
                            <th>Type:</th>
                            <td>
                                <span class="badge bg-info">
                                    {{ ucfirst($content->content_type) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge bg-{{ $content->is_active ? 'success' : 'danger' }}">
                                    {{ $content->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $content->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $content->updated_at->format('M d, Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="card-title">Description</h5>
                    <p class="card-text">{{ $content->description ?? 'No description provided.' }}</p>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="card-title">Content</h5>
                    <div class="card">
                        <div class="card-body">
                            @if($content->content_type == 'text')
                                <pre class="mb-0">{{ $content->content }}</pre>
                            @elseif($content->content_type == 'image')
                                <img src="{{ $content->content }}" alt="{{ $content->title }}" class="img-fluid">
                            @elseif($content->content_type == 'video')
                                <video controls class="w-100">
                                    <source src="{{ $content->content }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @elseif($content->content_type == 'audio')
                                <audio controls class="w-100">
                                    <source src="{{ $content->content }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 text-end">
                    <form action="{{ route('content-creation.destroy', $content) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this content?')">
                            <i class="fas fa-trash"></i> Delete Content
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 