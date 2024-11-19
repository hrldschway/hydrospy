<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        return Lesson::with('cards')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|integer',
            'title' => 'required|string',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer',
        ]);

        $lesson = Lesson::create($validated);
        return response()->json(['data' => $lesson], 201);
    }

    public function show(Lesson $lesson)
    {
        return $lesson->load('cards');
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'course_id' => 'integer',
            'title' => 'string',
            'content' => 'string',
            'video_url' => 'string',
            'duration' => 'integer',
            'order' => 'integer',
        ]);

        $lesson->update($validated);
        return response()->json(['data' => $lesson], 200);
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return response()->json(['message' => 'Lesson deleted'], 200);
    }
}
