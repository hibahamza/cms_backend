<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\PlaylistGroup;
use App\Models\Media;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientPlaylistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $playlists = Playlist::where('client_id', $client->id)
                           ->with('playlistGroup')
                           ->withCount('media')
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);
        
        return view('client.playlists.index', compact('playlists'));
    }

    public function create()
    {
        $client = Auth::guard('client')->user();
        
        $playlistGroups = PlaylistGroup::where('client_id', $client->id)
                                     ->where('is_active', true)
                                     ->orderBy('name')
                                     ->get();
        
        return view('client.playlists.create', compact('playlistGroups'));
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'playlist_group_id' => 'nullable|exists:playlist_groups,id',
            'is_active' => 'boolean',
            'auto_play' => 'boolean',
            'loop_playlist' => 'boolean',
            'transition_duration' => 'nullable|integer|min:0|max:10'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['is_active'] = $request->has('is_active');
        $validated['auto_play'] = $request->has('auto_play');
        $validated['loop_playlist'] = $request->has('loop_playlist');
        $validated['transition_duration'] = $validated['transition_duration'] ?? 3; // Default 3 seconds
        
        $playlist = Playlist::create($validated);
        
        return redirect()->route('client.playlists.show', $playlist)
            ->with('success', 'Playlist created successfully.');
    }

    public function show(Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $playlist->load(['media', 'playlistGroup']);
        
        $availableMedia = Media::where('client_id', $client->id)
                             ->whereNull('player_id')
                             ->orderBy('title')
                             ->get();
        
        $devices = Device::where('client_id', $client->id)
                       ->where('status', 'active')
                       ->orderBy('name')
                       ->get();
        
        return view('client.playlists.show', compact('playlist', 'availableMedia', 'devices'));
    }

    public function edit(Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $playlistGroups = PlaylistGroup::where('client_id', $client->id)
                                     ->where('is_active', true)
                                     ->orderBy('name')
                                     ->get();
        
        return view('client.playlists.edit', compact('playlist', 'playlistGroups'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'playlist_group_id' => 'nullable|exists:playlist_groups,id',
            'is_active' => 'boolean',
            'auto_play' => 'boolean',
            'loop_playlist' => 'boolean',
            'transition_duration' => 'nullable|integer|min:0|max:10'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        $validated['auto_play'] = $request->has('auto_play');
        $validated['loop_playlist'] = $request->has('loop_playlist');
        
        $playlist->update($validated);
        
        return redirect()->route('client.playlists.show', $playlist)
            ->with('success', 'Playlist updated successfully.');
    }

    public function destroy(Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Detach all media from the playlist
        $playlist->media()->detach();
        
        // Detach from all devices
        $playlist->devices()->detach();
        
        $playlist->delete();
        
        return redirect()->route('client.playlists.index')
            ->with('success', 'Playlist deleted successfully.');
    }

    public function assignToDevice(Request $request, Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'priority' => 'nullable|integer|min:1|max:10'
        ]);
        
        // Check if device belongs to client
        $device = Device::where('id', $validated['device_id'])
                      ->where('client_id', $client->id)
                      ->first();
        
        if (!$device) {
            return back()->with('error', 'Device not found or not authorized.');
        }
        
        $priority = $validated['priority'] ?? 1;
        
        // Attach playlist to device with priority
        $playlist->devices()->syncWithoutDetaching([
            $validated['device_id'] => ['priority' => $priority]
        ]);
        
        return back()->with('success', 'Playlist assigned to device successfully.');
    }

    public function addMedia(Request $request, Playlist $playlist)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
            'order' => 'nullable|integer|min:0'
        ]);
        
        // Check if media belongs to client
        $media = Media::where('id', $validated['media_id'])
                    ->where('client_id', $client->id)
                    ->first();
        
        if (!$media) {
            return back()->with('error', 'Media not found or not authorized.');
        }
        
        $order = $validated['order'] ?? $playlist->media()->count();
        
        // Attach media to playlist with order
        $playlist->media()->syncWithoutDetaching([
            $validated['media_id'] => ['order' => $order]
        ]);
        
        return back()->with('success', 'Media added to playlist successfully.');
    }

    public function removeMedia(Playlist $playlist, Media $media)
    {
        $client = Auth::guard('client')->user();
        
        if ($playlist->client_id != $client->id || $media->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $playlist->media()->detach($media->id);
        
        return back()->with('success', 'Media removed from playlist successfully.');
    }
}

