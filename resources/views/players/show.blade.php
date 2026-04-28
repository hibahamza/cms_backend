@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2>Player Details</h2>
        </div>
        <div class="col text-end">
            <div class="btn-group">
                <a href="{{ route('players.edit', $player) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('players.destroy', $player) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this player?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title">{{ $player->name }}</h5>
                    <p class="card-text">
                        <strong>Email:</strong> {{ $player->email }}<br>
                        <strong>Phone:</strong> {{ $player->phone ?? 'N/A' }}<br>
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $player->status === 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($player->status) }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h6 class="mb-3">Address Information</h6>
                    <p class="card-text">
                        <strong>Address:</strong><br>
                        {{ $player->address ?? 'N/A' }}<br>
                        @if($player->city || $player->state || $player->postal_code)
                            {{ $player->city ?? '' }}, {{ $player->state ?? '' }} {{ $player->postal_code ?? '' }}<br>
                        @endif
                        {{ $player->country ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('players.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Players
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 