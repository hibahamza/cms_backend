<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\PlaylistGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientPlaylistGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $playlistGroups = PlaylistGroup::where('client_id', $client->id)
                                    ->withCount('playlists')
                                    ->orderBy('name')
                                    ->paginate(15);
        
        return view('client.playlist-groups.index', compact('playlistGroups'));
    }

    public function create()
    {
        return view('client.playlist-groups.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['is_active'] = $request->has('is_active');
        $validated['color'] = $validated['color'] ?? '#3498db'; // Default color
        
        PlaylistGroup::create($validated);
        
        return redirect()->route('client.playlist-groups.index')
            ->with('success', 'Playlist group created successfully.');
    }

    public function show(PlaylistGroup $playlistGroup)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlistGroup->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $playlistGroup->load('playlists');
        
        return view('client.playlist-groups.show', compact('playlistGroup'));
    }

    public function edit(PlaylistGroup $playlistGroup)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlistGroup->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.playlist-groups.edit', compact('playlistGroup'));
    }

    public function update(Request $request, PlaylistGroup $playlistGroup)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlistGroup->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $playlistGroup->update($validated);
        
        return redirect()->route('client.playlist-groups.index')
            ->with('success', 'Playlist group updated successfully.');
    }

    public function destroy(PlaylistGroup $playlistGroup)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlistGroup->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $playlistGroup->delete();
        
        return redirect()->route('client.playlist-groups.index')
            ->with('success', 'Playlist group deleted successfully.');
    }
}

