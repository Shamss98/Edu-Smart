<?php

namespace App\Services;

use App\Models\Exercise;
use App\Models\Lesson;

class ExerciseService
{
    public function showByLesson(Lesson $lesson)
    {
        $exercises = $lesson->exercises;
        return compact('lesson', 'exercises');
    }
}
