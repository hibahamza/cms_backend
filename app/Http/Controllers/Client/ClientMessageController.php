<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:client');
    }

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        $messages = Message::where('client_id', $client->id)
                          ->orderBy('created_at', 'desc')
                          ->paginate(15);
        
        return view('client.messages.index', compact('messages'));
    }

    public function create()
    {
        return view('client.messages.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'target_devices' => 'nullable|array',
            'target_devices.*' => 'exists:devices,id'
        ]);
        
        $validated['client_id'] = $client->id;
        $validated['status'] = 'pending';
        
        $message = Message::create($validated);
        
        if ($request->has('target_devices')) {
            $message->devices()->attach($request->target_devices);
        }
        
        return redirect()->route('client.messages.index')
            ->with('success', 'Message created successfully.');
    }

    public function show(Message $message)
    {
        $client = Auth::guard('client')->user();
        
        if ($message->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.messages.show', compact('message'));
    }

    public function edit(Message $message)
    {
        $client = Auth::guard('client')->user();
        
        if ($message->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('client.messages.edit', compact('message'));
    }

    public function update(Request $request, Message $message)
    {
        $client = Auth::guard('client')->user();
        
        if ($message->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'target_devices' => 'nullable|array',
            'target_devices.*' => 'exists:devices,id'
        ]);
        
        $message->update($validated);
        
        if ($request->has('target_devices')) {
            $message->devices()->sync($request->target_devices);
        } else {
            $message->devices()->detach();
        }
        
        return redirect()->route('client.messages.index')
            ->with('success', 'Message updated successfully.');
    }

    public function destroy(Message $message)
    {
        $client = Auth::guard('client')->user();
        
        if ($message->client_id != $client->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $message->devices()->detach();
        $message->delete();
        
        return redirect()->route('client.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}

