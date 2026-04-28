@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2>Tutorials</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('tutorials.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Tutorial
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($tutorials as $tutorial)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($tutorial->thumbnail)
                        <img src="{{ $tutorial->thumbnail_url }}" class="card-img-top" alt="{{ $tutorial->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $tutorial->title }}</h5>
                        <p class="card-text">{{ Str::limit($tutorial->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('tutorials.show', $tutorial) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <div class="btn-group">
                                <a href="{{ route('tutorials.edit', $tutorial) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tutorials.destroy', $tutorial) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this tutorial?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No tutorials found. Create your first tutorial!
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $tutorials->links() }}
    </div>
</div>
@endsection 