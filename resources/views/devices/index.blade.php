@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Devices</h1>
        <a href="{{ route('devices.create') }}" class="btn btn-primary">Add New Device</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Device ID</th>
                            <th>Status</th>
                            <th>Resolution</th>
                            <th>4K Support</th>
                            <th>Last Seen</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($devices as $device)
                        <tr>
                            <td>{{ $device->name }}</td>
                            <td>{{ $device->device_id }}</td>
                            <td>
                                <span class="badge bg-{{ $device->status === 'online' ? 'success' : 'danger' }}">
                                    {{ $device->status }}
                                </span>
                            </td>
                            <td>{{ $device->resolution }}</td>
                            <td>
                                <span class="badge bg-{{ $device->is_4k_supported ? 'success' : 'secondary' }}">
                                    {{ $device->is_4k_supported ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td>{{ $device->last_seen }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('devices.edit', $device) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('devices.destroy', $device) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 