<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->take(6)->get();
        $courses = Course::where('is_published', true)
        ->with('category', 'sections.lessons', 'sections.lessons.exercises')
        ->take(6)->get();
        return view('Frontend.home ', compact('categories', 'courses',));
    }
}
