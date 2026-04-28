@extends('layouts.app')

@section('title', 'Data Feed Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Feed Details</h1>
        <div>
            <a href="{{ route('data-feeds.edit', $dataFeed->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('data-feeds.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Basic Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">Name</th>
                            <td>{{ $dataFeed->name }}</td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>
                                <span class="badge bg-primary">{{ strtoupper($dataFeed->type) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>URL</th>
                            <td>
                                <a href="{{ $dataFeed->url }}" target="_blank" class="text-decoration-none">
                                    {{ $dataFeed->url }}
                                    <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge {{ $dataFeed->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $dataFeed->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Additional Information</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%">Update Interval</th>
                            <td>{{ $dataFeed->update_interval }} minutes</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $dataFeed->last_updated_at ? $dataFeed->last_updated_at->format('Y-m-d H:i:s') : 'Never' }}</td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $dataFeed->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $dataFeed->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">Description</h5>
                <div class="card">
                    <div class="card-body">
                        {{ $dataFeed->description ?: 'No description provided.' }}
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">Recent Feed Items</h5>
                @if($dataFeed->items->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Published At</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dataFeed->items->take(5) as $item)
                                    <tr>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->published_at->format('Y-m-d H:i:s') }}</td>
                                        <td>
                                            <span class="badge {{ $item->is_processed ? 'bg-success' : 'bg-warning' }}">
                                                {{ $item->is_processed ? 'Processed' : 'Pending' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($dataFeed->items->count() > 5)
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-sm btn-outline-primary">View All Items</a>
                        </div>
                    @endif
                @else
                    <div class="alert alert-info">
                        No feed items available yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 