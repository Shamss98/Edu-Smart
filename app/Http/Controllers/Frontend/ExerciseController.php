<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Services\ExerciseService;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    protected $exerciseService;
    public function __construct(ExerciseService $exerciseService)
    {
        $this->exerciseService = $exerciseService;
    }
    public function showByLesson(Lesson $lesson)
    {
        $data = $this->exerciseService->showByLesson($lesson);
        return view('Frontend.exercises.show', [
            'lesson' => $data['lesson'],
            'exercises' => $data['exercises'],
        ]);
    }
}
