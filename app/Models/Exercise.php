<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Exercise extends Model
{
    use HasTranslations, LogsActivity;

    protected $table = 'exercises';

    protected $fillable = [
        'lesson_id',
        'type',
        'question',
        'options',
        'answer',
    ];

    public $translatable = [
        'type',
        'question',
        'options',
        'answer',
    ];
    protected $casts = [
        'type' => 'array',
        'question' => 'array',
        'options' => 'array',
        'answer' => 'array',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'exercise_submissions')
        ->withPivot(['submitted_at', 'score', 'answer'])
        ->withTimestamps();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['lesson_id', 'type', 'question', 'options', 'answer'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
