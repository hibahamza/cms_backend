<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($activities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'description' => 'required|string',
            'related_model' => 'nullable|string',
            'related_id' => 'nullable|integer',
        ]);

        $activity = Activity::create([
            'type' => $request->type,
            'description' => $request->description,
            'user_id' => Auth::id(),
            'related_model' => $request->related_model,
            'related_id' => $request->related_id,
        ]);

        return response()->json($activity, 201);
    }

    public function show(Activity $activity)
    {
        return response()->json($activity->load('user'));
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return response()->json(null, 204);
    }
} 