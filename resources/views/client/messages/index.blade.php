@extends('layouts.client')

@section('title', 'Messages')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Messages</h3>
                    <a href="{{ route('client.messages.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Message
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($messages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Content</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($messages as $message)
                                    <tr>
                                        <td><strong>{{ $message->subject }}</strong></td>
                                        <td>{{ Str::limit($message->content, 100) }}</td>
                                        <td>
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
                                        </td>
                                        <td>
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
                                        </td>
                                        <td><small class="text-muted">{{ $message->created_at->format('M d, Y') }}</small></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('client.messages.show', $message) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('client.messages.edit', $message) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('client.messages.destroy', $message) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?')">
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
                            {{ $messages->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No messages found</h5>
                            <p class="text-muted">Create your first message to get started.</p>
                            <a href="{{ route('client.messages.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Message
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

