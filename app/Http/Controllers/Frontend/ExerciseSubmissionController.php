<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Services\ExerciseSubmissionService;
use Illuminate\Http\Request;

class ExerciseSubmissionController extends Controller
{
    protected $exerciseService;

    public function __construct(ExerciseSubmissionService $exerciseService)
    {
        $this->exerciseService = $exerciseService;
    }

    public function store(Request $request, Lesson $lesson)
    {
        $result = $this->exerciseService->store($lesson, $request);

        return back()->with(
            'success',
            "✅ تم إرسال إجاباتك! عدد الإجابات الصحيحة: {$result['correctAnswers']} من أصل {$result['totalExercises']}."
        );
    }
}
