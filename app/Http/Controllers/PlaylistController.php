<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Device;
use App\Models\Media;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::with('media')->latest()->get();
        $devices = Device::all();
        return view('playlists.index', compact('playlists', 'devices'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'display_duration' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        Playlist::create($validated);

        return redirect()->route('playlists.index')
            ->with('success', 'Playlist created successfully.');
    }

    public function show(Playlist $playlist)
    {
        $playlist->load('media');
        return view('playlists.show', compact('playlist'));
    }

    public function edit(Playlist $playlist)
    {
        $media = Media::all();
        return view('playlists.edit', compact('playlist', 'media'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'display_duration' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $playlist->update($validated);

        return redirect()->route('playlists.index')
            ->with('success', 'Playlist updated successfully.');
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->delete();

        return redirect()->route('playlists.index')
            ->with('success', 'Playlist deleted successfully.');
    }

    public function assignToDevice(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'devices' => 'required|array',
            'devices.*' => 'exists:devices,id'
        ]);

        $playlist->devices()->sync($validated['devices']);

        return redirect()->route('playlists.index')
            ->with('success', 'Playlist assigned to devices successfully.');
    }

    public function addMedia(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
            'order' => 'required|integer|min:0'
        ]);

        $playlist->media()->attach($validated['media_id'], ['order' => $validated['order']]);

        return redirect()->route('playlists.edit', $playlist)
            ->with('success', 'Media added to playlist successfully.');
    }

    public function removeMedia(Playlist $playlist, Media $media)
    {
        $playlist->media()->detach($media->id);

        return redirect()->route('playlists.edit', $playlist)
            ->with('success', 'Media removed from playlist successfully.');
    }
}
