<?php

namespace App\Services;

use App\Models\Lesson;;

class LessonService
{
    public function getShowLesson($id)
    {

        $lesson = Lesson::with('section')->findOrFail($id);
        $section = $lesson->section;


        $lessons = Lesson::where('section_id', $section->id)
            ->orderBy('order', 'asc')
            ->get();

            return compact('lessons', 'section');

    }

public function watchLesson($id)
{
    $lesson = Lesson::with(['section', 'exercises'])->findOrFail($id);
    $section = $lesson->section;

    if ($section->is_locked) {
        return ['locked' => true, 'lesson' => $lesson];
    }

    $in_preview = (bool) $lesson->in_preview;

    $allLessons = Lesson::where('section_id', $section->id)
        ->orderBy('order', 'asc')
        ->get();

    $currentIndex = $allLessons->search(fn($item) => $item->id === $lesson->id);
    $previousLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
    $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

    return [
        'lesson' => $lesson,
        'section' => $section,
        'previousLesson' => $previousLesson,
        'nextLesson' => $nextLesson,
        'currentIndex' => $currentIndex,
        'allLessons' => $allLessons,
        'in_preview' => $in_preview,
        'locked' => false,
    ];
}
}
