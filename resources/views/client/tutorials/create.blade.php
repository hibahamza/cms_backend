@extends('layouts.client')

@section('title', 'Create Tutorial')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Create Tutorial</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">Tutorial creation form will be implemented here.</p>
                    <a href="{{ route('client.tutorials.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

