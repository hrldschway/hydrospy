<?php

namespace App\Http\Controllers;

use App\Models\Advisory;

class AdvisoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.advisories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Advisory $advisory)
    {
        return view('pages.advisories.show', compact('advisory'));
    }
}
