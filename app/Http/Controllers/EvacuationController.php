<?php

namespace App\Http\Controllers;

use App\Models\Evacuation;
use Illuminate\Http\Request;

class EvacuationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.evacuations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evacuation $evacuation)
    {
        return view('pages.evacuations.show', compact('evacuation'));
    }
}
