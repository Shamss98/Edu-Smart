<?php

namespace App\Services;

use App\Models\Exercise;
use App\Models\ExerciseSubmission;
use Illuminate\Support\Facades\Auth;

class ExerciseSubmissionService
{
   public function store($lesson, $request)
    {
        // نجيب كل التمارين الخاصة بالدرس
        $exercises = Exercise::where('lesson_id', $lesson->id)->get();

        $totalScore = 0;
        $correctAnswers = 0;

        foreach ($exercises as $exercise) {
            $inputName = 'exercise_' . $exercise->id;
            $answer = $request->input($inputName);

            if ($answer === null) {
                continue;
            }

            $isCorrect = false;
            $score = 0;

            // نجيب الإجابة الصحيحة (JSON أو نص)
            $correctAnswer = is_array($exercise->answer)
                ? ($exercise->answer['ar'] ?? reset($exercise->answer))
                : $exercise->answer;

            if (is_array($answer)) {
                $answer = json_encode($answer);
            }

            // مقارنة الإجابتين
            if (trim(strtolower($answer)) == trim(strtolower($correctAnswer))) {
                $isCorrect = true;
                $score = 1;
                $correctAnswers++;
            }

            $totalScore += $score;

            // نحفظ أو نحدّث الإجابة
            ExerciseSubmission::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'exercise_id' => $exercise->id,
                ],
                [
                    'answer' => $answer,
                    'score' => $score,
                    'submitted_at' => now(),
                ]
            );
        }

        // نرجع البيانات علشان الكنترولر يستخدمها في الرد
        return [
            'correctAnswers' => $correctAnswers,
            'totalExercises' => $exercises->count(),
            'totalScore' => $totalScore,
        ];
    }
}
