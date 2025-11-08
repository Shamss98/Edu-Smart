<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function show(Section $section)
    {
        $section->load(['course', 'lessons']);

        return view('Frontend.sections.show', [
            'section' => $section,
            'course' => $section->course,
            'lessons' => $section->lessons,
        ]);
    }
}
