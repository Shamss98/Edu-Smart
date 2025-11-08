<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {

        $query = trim($request->input('q'));

        if (! $query) {
            return redirect()->route('home')->with('error', 'Please enter a search query');
        }


        $categories = Category::where(function ($q) use ($query) {
            $q->whereRaw("JSON_EXTRACT(name, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(name, '$.en') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(description, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(description, '$.en') LIKE ?", ["%{$query}%"]);
        })->get();


        $courses = Course::where(function ($q) use ($query) {
            $q->whereRaw("JSON_EXTRACT(title, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(description, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(description, '$.en') LIKE ?", ["%{$query}%"]);
        })->get();


        $sections = Section::where(function ($q) use ($query) {
            $q->whereRaw("JSON_EXTRACT(title, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%{$query}%"]);
        })->get();


        $lessons = Lesson::where(function ($q) use ($query) {
            $q->whereRaw("JSON_EXTRACT(title, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(title, '$.en') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(content, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(content, '$.en') LIKE ?", ["%{$query}%"]);
        })->get();


        $exercises = Exercise::where(function ($q) use ($query) {
            $q->whereRaw("JSON_EXTRACT(question, '$.ar') LIKE ?", ["%{$query}%"])
                ->orWhereRaw("JSON_EXTRACT(question, '$.en') LIKE ?", ["%{$query}%"]);
        })->get();

        return view('Frontend.search.index', compact('query', 'categories', 'courses', 'sections', 'lessons', 'exercises'));
    }
}
