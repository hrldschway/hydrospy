<?php

namespace App\Http\Controllers;

use App\Enums\AgencyType;
use App\Models\Agency;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.agencies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Agency $agency)
    {
        return view('pages.agencies.show', compact('agency'));
    }
}
