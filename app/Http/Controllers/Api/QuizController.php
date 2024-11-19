<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        return Quiz::with('questions')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|integer',
            'title' => 'required|string',
        ]);

        $quiz = Quiz::create($validated);
        return response()->json(['data' => $quiz], 201);
    }

    public function show(Quiz $quiz)
    {
        return $quiz->load('questions');
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'lesson_id' => 'integer',
            'title' => 'string',
        ]);

        $quiz->update($validated);
        return response()->json(['data' => $quiz], 200);
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return response()->json(['message' => 'Quiz deleted'], 200);
    }
}
