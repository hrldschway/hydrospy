<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index()
    {
        return Option::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|integer',
            'option_text' => 'required|string',
            'is_correct' => 'required|boolean',
        ]);

        $option = Option::create($validated);
        return response()->json(['data' => $option], 201);
    }

    public function show(Option $option)
    {
        return $option;
    }

    public function update(Request $request, Option $option)
    {
        $validated = $request->validate([
            'question_id' => 'integer',
            'option_text' => 'string',
            'is_correct' => 'boolean',
        ]);

        $option->update($validated);
        return response()->json(['data' => $option], 200);
    }

    public function destroy(Option $option)
    {
        $option->delete();
        return response()->json(['message' => 'Option deleted'], 200);
    }
}
