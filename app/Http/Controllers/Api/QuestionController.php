<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return Question::with('options')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|integer',
            'question_text' => 'required|string',
            'question_type' => 'required|string',
        ]);

        $question = Question::create($validated);
        return response()->json(['data' => $question], 201);
    }

    public function show(Question $question)
    {
        return $question->load('options');
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'quiz_id' => 'integer',
            'question_text' => 'string',
            'question_type' => 'string',
        ]);

        $question->update($validated);
        return response()->json(['data' => $question], 200);
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return response()->json(['message' => 'Question deleted'], 200);
    }
}
