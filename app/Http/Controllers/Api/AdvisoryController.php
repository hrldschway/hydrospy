<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdvisoryResource;
use App\Models\Advisory;
use Illuminate\Http\Request;

class AdvisoryController extends Controller
{
    public function index(Request $request)
    {
        $advisories = Advisory::where('is_visible', true)->get();

        return response()->json([AdvisoryResource::collection($advisories)]);
    }
}
