<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\LessonService;

class LessonController extends Controller
{
    protected $lessonService;

    public function __construct(LessonService $lessonService)
    {
        $this->lessonService = $lessonService;
    }

    public function watchLesson($id)
    {
        $data = $this->lessonService->watchLesson($id);

        if ($data['locked']) {
            return redirect()->route('lessons.show', $data['lesson']->id)
                ->with('error', 'هذا القسم مقفول حاليًا 🚫');
        }

        return view('Frontend.lessons.watch', $data);
    }

    public function showLesson($id)
    {
        $data = $this->lessonService->getShowLesson($id);
        return view('Frontend.lessons.show', $data);
    }
}
