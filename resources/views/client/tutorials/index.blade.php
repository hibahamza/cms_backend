@extends('layouts.client')

@section('title', 'Tutorials')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Tutorials</h3>
                    <a href="{{ route('client.tutorials.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Tutorial
                    </a>
                </div>
                <div class="card-body">
                    @if($tutorials->count() > 0)
                        <div class="row">
                            @foreach($tutorials as $tutorial)
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $tutorial->title }}</h5>
                                        <p class="card-text">{{ Str::limit($tutorial->description, 100) }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-secondary">{{ ucfirst($tutorial->difficulty) }}</span>
                                            <a href="{{ route('client.tutorials.show', $tutorial) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        {{ $tutorials->links() }}
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No tutorials found</h5>
                            <a href="{{ route('client.tutorials.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Tutorial
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

