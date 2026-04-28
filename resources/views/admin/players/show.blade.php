@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="card-title">Player Details</h3>
                    <div>
                        <a href="{{ route('admin.players.edit', $player->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.players.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px;">ID</th>
                                    <td>{{ $player->id }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $player->name }}</td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td>{{ $player->location }}</td>
                                </tr>
                                <tr>
                                    <th>MAC Address</th>
                                    <td>{{ $player->mac_address }}</td>
                                </tr>
                                <tr>
                                    <th>Player Type</th>
                                    <td>{{ $player->player_type }}</td>
                                </tr>
                                <tr>
                                    <th>Software Version</th>
                                    <td>{{ $player->software_version ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Hardware Model</th>
                                    <td>{{ $player->hardware_model ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $player->created_at->format('F d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $player->updated_at->format('F d, Y h:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.players.edit', $player->id) }}" class="btn btn-primary">
                                            <i class="fas fa-edit"></i> Edit This Player
                                        </a>
                                        
                                        <form action="{{ route('admin.players.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this player?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="fas fa-trash"></i> Delete This Player
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 