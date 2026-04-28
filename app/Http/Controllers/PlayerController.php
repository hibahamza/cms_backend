<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    // Display all players
    public function index()
    {
        $players = Player::latest()->paginate(10);
        return view('players.index', compact('players'));
    }

    // Show the form to create a new player
    public function create()
    {
        return view('players.create');
    }

    // Store the new player
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'player_type' => 'nullable|string|max:100',
            'software_version' => 'nullable|string|max:100',
            'hardware_model' => 'nullable|string|max:100',
            'client_id' => 'nullable|integer|exists:clients,id',
        ]);

        Player::create($validated);

        return redirect()->route('players.index')
            ->with('success', 'Player created successfully.');
    }

    // Show a single player
    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    // Delete a player
    public function destroy(Player $player)
    {
        $player->delete();
        return redirect()->route('players.index')
            ->with('success', 'Player deleted successfully.');
    }
}
