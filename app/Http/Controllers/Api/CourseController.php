<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return Course::with('lessons')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'level' => 'nullable|string',
            'category_id' => 'required|integer',
            'author_id' => 'required|integer',
            'thumbnail' => 'nullable|string',
        ]);

        $course = Course::create($validated);
        return response()->json(['data' => $course], 201);
    }

    public function show(Course $course)
    {
        return $course->load('lessons');
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'string',
            'description' => 'string',
            'level' => 'string',
            'category_id' => 'integer',
            'author_id' => 'integer',
            'thumbnail' => 'string',
        ]);

        $course->update($validated);
        return response()->json(['data' => $course], 200);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Course deleted'], 200);
    }
}
