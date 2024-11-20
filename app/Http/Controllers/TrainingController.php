<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function categories()
    {
        return view('pages.training.categories.index');
    }

    public function courses()
    {
        return view('pages.training.courses.index');
    }

    public function getCategories(Request $request)
    {
        $categories = Category::select('id', 'name as text');

        if ($request->search) {
            $categories = $categories->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $categories->orderBy('name');
        
        $categories = $categories->simplePaginate(5);
        return response()->json([
            'results' => $categories->items(),
            'hasMorePages' => $categories->hasMorePages()
        ]);
    }
}
