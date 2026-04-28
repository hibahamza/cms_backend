<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientLocationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();

        $query = Location::where('client_id', $client->id);

        if ($name = request('name')) {
            $query->where('name', 'like', '%' . $name . '%');
        }

        if ($city = request('city')) {
            $query->where('city', 'like', '%' . $city . '%');
        }

        $locations = $query->orderBy('name')->paginate(15);

        return view('client.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('client.locations.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'description' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['status'] = 'active';
        
        Location::create($validated);
        
        return redirect()->route('client.locations.index')
            ->with('success', 'Location created successfully.');
    }

    public function show(Location $location)
    {
        $client = Auth::guard('client')->user();
        
        if ($location->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        $client = Auth::guard('client')->user();
        
        if ($location->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $client = Auth::guard('client')->user();
        
        if ($location->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'description' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive'
        ]);
        
        $location->update($validated);
        
        return redirect()->route('client.locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $client = Auth::guard('client')->user();
        
        if ($location->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $location->delete();
        
        return redirect()->route('client.locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}

