<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(Subject $subject)
    {
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $request->validate([
            'activity_type' => 'required',
            'activity_date' => 'required|date',
        ]);

        $subject->activities()->create($request->all());
        return redirect()->route('subjects.show', $subject->id);
    }

    public function edit(Subject $subject, Activity $activity)
    {
        return view('activities.edit', compact('subject', 'activity'));
    }

    public function update(Request $request, Subject $subject, Activity $activity)
    {
        $request->validate([
            'activity_type' => 'required',
            'activity_date' => 'required|date',
        ]);

        $activity->update($request->all());
        return redirect()->route('subjects.show', $subject->id);
    }

    public function destroy(Subject $subject, Activity $activity)
    {
        $activity->delete();
        return redirect()->route('subjects.show', $subject->id);
    }
}