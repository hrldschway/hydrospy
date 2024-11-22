<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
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

    public function courseDetails(Course $course)
    {
        return view('pages.training.courses.show', compact('course'));
    }

    public function lessonDetails(Lesson $lesson)
    {
        return view('pages.training.lessons.show', compact('lesson'));
    }

    public function cardDetails(Card $card)
    {
        return view('pages.training.cards.show', compact('card'));
    }
}
