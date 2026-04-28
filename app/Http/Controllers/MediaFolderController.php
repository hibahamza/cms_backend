<?php

namespace App\Http\Controllers;

use App\Models\MediaFolder;
use App\Models\Client;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaFolderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Apply filters based on request parameters
        $query = MediaFolder::query();
        
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        } else {
            // By default, only return top-level folders (no parent)
            $query->whereNull('parent_id');
        }
        
        if ($request->has('client_id')) {
            $query->where('client_id', $request->input('client_id'));
        }
        
        if ($request->has('player_id')) {
            $query->where('player_id', $request->input('player_id'));
        }
        
        if ($request->has('type')) {
            $query->where('type', $request->input('type'));
        }
        
        $folders = $query->get();
        return response()->json($folders);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:media_folders,id',
            'client_id' => 'nullable|exists:clients,id',
            'player_id' => 'nullable|exists:players,id',
            'type' => 'nullable|string|in:folder,client,player'
        ]);

        // Build folder path
        $path = 'media';
        
        if (!empty($validated['client_id'])) {
            $client = Client::find($validated['client_id']);
            $path .= '/' . Str::slug($client->name);
            
            if (!empty($validated['player_id'])) {
                $player = Player::find($validated['player_id']);
                $path .= '/' . Str::slug($player->name);
            }
        }
        
        if (!empty($validated['parent_id'])) {
            $parentFolder = MediaFolder::find($validated['parent_id']);
            if ($parentFolder) {
                $path = $parentFolder->path;
            }
        }
        
        $path .= '/' . Str::slug($validated['name']);
        
        // Create folder
        $folder = MediaFolder::create([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
            'client_id' => $validated['client_id'] ?? null, 
            'player_id' => $validated['player_id'] ?? null,
            'path' => $path,
            'type' => $validated['type'] ?? 'folder'
        ]);

        return response()->json([
            'success' => true,
            'folder' => $folder
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $folder = MediaFolder::with('children')->findOrFail($id);
        return response()->json($folder);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $folder = MediaFolder::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $folder->update($validated);
        
        return response()->json([
            'success' => true,
            'folder' => $folder
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $folder = MediaFolder::findOrFail($id);
        $folder->delete();
        
        return response()->json([
            'success' => true
        ]);
    }
    
    /**
     * Get folders by client
     */
    public function getClientFolders($clientId)
    {
        $folders = MediaFolder::where('client_id', $clientId)
            ->whereNull('player_id')
            ->get();
            
        return response()->json($folders);
    }
    
    /**
     * Get folders by player
     */
    public function getPlayerFolders($clientId, $playerId)
    {
        $folders = MediaFolder::where('client_id', $clientId)
            ->where('player_id', $playerId)
            ->get();
            
        return response()->json($folders);
    }
}
