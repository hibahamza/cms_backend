<?php

namespace App\Http\Controllers;

use App\Models\PlaylistGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlaylistGroupController extends Controller
{
    /**
     * Display a listing of the playlist groups.
     */
    public function index()
    {
        $playlistGroups = PlaylistGroup::withCount('playlists')->paginate(10);
        return view('playlist-groups.index', compact('playlistGroups'));
    }

    /**
     * Show the form for creating a new playlist group.
     */
    public function create()
    {
        return view('playlist-groups.create');
    }

    /**
     * Store a newly created playlist group.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $playlistGroup = PlaylistGroup::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('playlist-groups.index')
            ->with('success', 'Playlist group created successfully.');
    }

    /**
     * Display the specified playlist group.
     */
    public function show(PlaylistGroup $playlistGroup)
    {
        $playlistGroup->load('playlists');
        return view('playlist-groups.show', compact('playlistGroup'));
    }

    /**
     * Show the form for editing the specified playlist group.
     */
    public function edit(PlaylistGroup $playlistGroup)
    {
        return view('playlist-groups.edit', compact('playlistGroup'));
    }

    /**
     * Update the specified playlist group.
     */
    public function update(Request $request, PlaylistGroup $playlistGroup)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $playlistGroup->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('playlist-groups.index')
            ->with('success', 'Playlist group updated successfully.');
    }

    /**
     * Remove the specified playlist group.
     */
    public function destroy(PlaylistGroup $playlistGroup)
    {
        // Check if the playlist group has any playlists
        if ($playlistGroup->playlists()->exists()) {
            return redirect()->route('playlist-groups.index')
                ->with('error', 'Cannot delete playlist group with associated playlists.');
        }

        $playlistGroup->delete();

        return redirect()->route('playlist-groups.index')
            ->with('success', 'Playlist group deleted successfully.');
    }
} 