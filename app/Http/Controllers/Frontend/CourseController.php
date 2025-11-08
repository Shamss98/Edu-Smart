<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected $CourseService;

    public function __construct(CourseService $CourseService)
    {
        $this->CourseService = $CourseService;
    }
    public function index()
    {
        $courses = $this->CourseService->getCourses();
        return view('Frontend.courses.index', compact('courses'));
    }
    public function showCourse($slug)
    {
        $course = $this->CourseService->showCourse($slug);
        return view('Frontend.courses.show', compact('course'));
    }
}
