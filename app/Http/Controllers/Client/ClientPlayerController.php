<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\ClientMacAddress;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientPlayerController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        // Show MAC-based devices as players for clients
        $players = \App\Models\ClientMacAddress::where('client_id', $client->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('client.players.index', compact('players'));
    }

    public function online()
    {
        $client = Auth::guard('client')->user();
        $players = \App\Models\ClientMacAddress::where('client_id', $client->id)
            ->where('updated_at', '>=', now()->subMinutes(1))
            ->orderBy('updated_at', 'desc')
            ->paginate(15);
        return view('client.players.index', compact('players'));
    }

    public function create()
    {
        $client = Auth::guard('client')->user();
        return view('client.players.create', compact('client'));
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mac_address' => 'required|string|max:255|unique:players',
            'location' => 'required|string|max:255',
            'player_type' => 'required|string|max:255',
            'software_version' => 'nullable|string|max:255',
            'hardware_model' => 'nullable|string|max:255',
        ]);

        $validated['client_id'] = $client->id;
        $validated['status'] = 'offline';

        Player::create($validated);

        return redirect()->route('client.players.index')
            ->with('success', 'Player created successfully.');
    }

    public function show($id)
    {
        $client = Auth::guard('client')->user();
        // Find MAC-based device for this client
        $record = ClientMacAddress::where('client_id', $client->id)->findOrFail($id);

        return view('client.players.show', [
            'record' => $record,
        ]);
    }

    public function edit(Player $player)
    {
        $client = Auth::guard('client')->user();
        
        // Ensure the player belongs to the current client
        if ($player->client_id !== $client->id) {
            abort(403, 'Unauthorized access to player.');
        }

        return view('client.players.edit', compact('player'));
    }

    public function update(Request $request, Player $player)
    {
        $client = Auth::guard('client')->user();
        
        // Ensure the player belongs to the current client
        if ($player->client_id !== $client->id) {
            abort(403, 'Unauthorized access to player.');
        }

        // Support schedule update via AJAX on MAC-based device view
        if ($request->has('playlist_group_id') && !$request->expectsJson()) {
            // No-op for classic Player model
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'mac_address' => 'sometimes|string|max:255|unique:players,mac_address,' . $player->id,
            'location' => 'sometimes|string|max:255',
            'player_type' => 'sometimes|string|max:255',
            'software_version' => 'nullable|string|max:255',
            'hardware_model' => 'nullable|string|max:255',
        ]);

        $player->update($validated);

        return redirect()->route('client.players.index')
            ->with('success', 'Player updated successfully.');
    }

    public function destroy(Player $player)
    {
        $client = Auth::guard('client')->user();
        
        // Ensure the player belongs to the current client
        if ($player->client_id !== $client->id) {
            abort(403, 'Unauthorized access to player.');
        }

        $player->delete();

        return redirect()->route('client.players.index')
            ->with('success', 'Player deleted successfully.');
    }
}
