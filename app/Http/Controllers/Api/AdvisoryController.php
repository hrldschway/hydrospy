<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdvisoryCollection;
use App\Http\Resources\AdvisoryResource;
use App\Models\Advisory;
use Illuminate\Http\Request;

class AdvisoryController extends Controller
{
    public function show(Advisory $advisory)
    {
        return response()->json(new AdvisoryResource($advisory));
    }

    public function index(Request $request)
    {
        $advisories = Advisory::where('is_visible', true)
            ->orderByDesc('date_published')->paginate();

        return response()->json(new AdvisoryCollection($advisories));
    }
}
