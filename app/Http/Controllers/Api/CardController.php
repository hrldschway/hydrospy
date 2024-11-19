<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {
        return Card::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|integer',
            'title' => 'nullable|string',
            'content' => 'required|string',
            'image_url' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $card = Card::create($validated);
        return response()->json(['data' => $card], 201);
    }

    public function show(Card $card)
    {
        return $card;
    }

    public function update(Request $request, Card $card)
    {
        $validated = $request->validate([
            'lesson_id' => 'integer',
            'title' => 'string',
            'content' => 'string',
            'image_url' => 'string',
            'order' => 'integer',
        ]);

        $card->update($validated);
        return response()->json(['data' => $card], 200);
    }

    public function destroy(Card $card)
    {
        $card->delete();
        return response()->json(['message' => 'Card deleted'], 200);
    }
}
