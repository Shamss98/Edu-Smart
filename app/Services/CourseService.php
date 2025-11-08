<?php

namespace App\Services;

use App\Models\Course;

class CourseService
{
    public function getCourses()
    {
        $courses = Course::where('is_published', true)->with('category')->paginate(10);
        return $courses;
    }

    public function showCourse($slug)
    {
        $course = Course::where( 'slug', $slug)->with('category', 'sections.lessons', 'sections.lessons.exercises')->firstOrFail();
        return $course;
    }
}
