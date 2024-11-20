<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function categories()
    {
        return view('pages.training.categories.index');
    }
}
