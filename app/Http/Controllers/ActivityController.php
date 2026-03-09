<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $activities = Activity::where('user_id', auth()->id())
            ->orderBy('activity_date', 'desc')
            ->get();
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'distance' => 'nullable|numeric|min:0',
            'calories' => 'required|integer|min:0',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $validated['user_id'] = auth()->id();
        Activity::create($validated);

        return redirect()->route('activities.index')
            ->with('success', 'Activité enregistrée avec succès');
    }

    public function edit(Activity $activity)
    {
        $this->authorize('update', $activity);
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity);
        
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'distance' => 'nullable|numeric|min:0',
            'calories' => 'required|integer|min:0',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $activity->update($validated);
        return redirect()->route('activities.index')
            ->with('success', 'Activité mise à jour avec succès');
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);
        $activity->delete();
        return redirect()->route('activities.index')
            ->with('success', 'Activité supprimée avec succès');
    }
} 