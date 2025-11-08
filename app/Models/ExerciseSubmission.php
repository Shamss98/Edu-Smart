<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseSubmission extends Model
{
    protected $table = 'exercise_submissions';
    protected $fillable = ['user_id', 'exercise_id', 'answer', 'score', 'submitted_at'];

    Public $translatable = ['answer'];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
        'answer' => 'array',
        'submitted_at' => 'datetime',
    ];
}
