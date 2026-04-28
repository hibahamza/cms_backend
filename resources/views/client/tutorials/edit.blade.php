@extends('layouts.client')

@section('title', 'Edit Tutorial: ' . $tutorial->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Edit Tutorial</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">Tutorial edit form will be implemented here.</p>
                    <a href="{{ route('client.tutorials.show', $tutorial) }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
