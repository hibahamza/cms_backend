@extends('layouts.client')

@section('title', 'Message: ' . $message->subject)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">{{ $message->subject }}</h3>
                    <div>
                        <a href="{{ route('client.messages.edit', $message) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('client.messages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Messages
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Priority:</strong>
                        @switch($message->priority)
                            @case('high')
                                <span class="badge bg-danger">High</span>
                                @break
                            @case('medium')
                                <span class="badge bg-warning">Medium</span>
                                @break
                            @case('low')
                                <span class="badge bg-info">Low</span>
                                @break
                        @endswitch
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong>
                        @switch($message->status)
                            @case('pending')
                                <span class="badge bg-warning">Pending</span>
                                @break
                            @case('sent')
                                <span class="badge bg-success">Sent</span>
                                @break
                            @case('delivered')
                                <span class="badge bg-primary">Delivered</span>
                                @break
                        @endswitch
                    </div>
                    <div class="mb-3">
                        <strong>Content:</strong>
                        <div class="border p-3 mt-2">
                            {{ $message->content }}
                        </div>
                    </div>
                    <div class="text-muted">
                        <small>Created: {{ $message->created_at->format('M d, Y \a\t H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

