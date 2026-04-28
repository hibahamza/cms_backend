<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('client')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        return view('admin.users.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'client_id' => 'nullable|exists:clients,id',
            'role' => 'required|in:admin,manager,user',
            'status' => 'required|in:active,inactive',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // If client_id is selected, set role to 'user' as clients are always users
        if (!empty($validated['client_id'])) {
            $client = Client::findOrFail($validated['client_id']);
            
            // Check if this client has reached their user quota
            $currentUserCount = User::where('client_id', $client->id)->count();
            if ($currentUserCount >= $client->qty_of_users) {
                return back()->withInput()->withErrors(['client_id' => 'This client has reached their user quota limit of ' . $client->qty_of_users . ' users.']);
            }
        }

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'clients'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'client_id' => 'nullable|exists:clients,id',
            'role' => 'required|in:admin,manager,user',
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // If client_id is selected and different from current, check quota
        if (!empty($validated['client_id']) && $validated['client_id'] != $user->client_id) {
            $client = Client::findOrFail($validated['client_id']);
            
            // Check if this client has reached their user quota
            $currentUserCount = User::where('client_id', $client->id)->count();
            if ($currentUserCount >= $client->qty_of_users) {
                return back()->withInput()->withErrors(['client_id' => 'This client has reached their user quota limit of ' . $client->qty_of_users . ' users.']);
            }
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
} 