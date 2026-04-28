<?php

namespace App\Http\Controllers;

use App\Models\DataFeed;
use Illuminate\Http\Request;

class DataFeedController extends Controller
{
    /**
     * Display a listing of the data feeds.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $feeds = DataFeed::latest()->paginate(10);
        return view('data-feeds.index', compact('feeds'));
    }

    /**
     * Show the form for creating a new data feed.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('data-feeds.create');
    }

    /**
     * Store a newly created data feed in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url',
            'type' => 'required|string|in:rss,json,xml',
            'update_interval' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        DataFeed::create($validated);

        return redirect()->route('data-feeds.index')
            ->with('success', 'Data feed created successfully.');
    }

    /**
     * Display the specified data feed.
     *
     * @param  \App\Models\DataFeed  $feed
     * @return \Illuminate\Http\Response
     */
    public function show(DataFeed $feed)
    {
        return view('data-feeds.show', compact('feed'));
    }

    /**
     * Show the form for editing the specified data feed.
     *
     * @param  \App\Models\DataFeed  $feed
     * @return \Illuminate\Http\Response
     */
    public function edit(DataFeed $feed)
    {
        return view('data-feeds.edit', compact('feed'));
    }

    /**
     * Update the specified data feed in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DataFeed  $feed
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DataFeed $feed)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url',
            'type' => 'required|string|in:rss,json,xml',
            'update_interval' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $feed->update($validated);

        return redirect()->route('data-feeds.index')
            ->with('success', 'Data feed updated successfully.');
    }

    /**
     * Remove the specified data feed from storage.
     *
     * @param  \App\Models\DataFeed  $feed
     * @return \Illuminate\Http\Response
     */
    public function destroy(DataFeed $feed)
    {
        $feed->delete();

        return redirect()->route('data-feeds.index')
            ->with('success', 'Data feed deleted successfully.');
    }
} 