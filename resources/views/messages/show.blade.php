@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2>Message Details</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Messages
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <h4>{{ $message->subject }}</h4>
                <div class="text-muted">
                    From: {{ $message->sender->name }}<br>
                    To: {{ $message->recipient->name }}<br>
                    Date: {{ $message->created_at->format('M d, Y H:i') }}
                </div>
            </div>

            <div class="message-content p-3 bg-light rounded">
                {!! nl2br(e($message->content)) !!}
            </div>

            <div class="mt-4">
                <form action="{{ route('messages.destroy', $message) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this message?')">
                        <i class="fas fa-trash"></i> Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 