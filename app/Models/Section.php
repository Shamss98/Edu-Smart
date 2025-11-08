<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Section extends Model
{
    use HasFactory, HasTranslations, LogsActivity;
    protected $fillable = [
        'title',
        
        'course_id',
        'order',
        'duration',
        'is_locked',
    ];

    public $translatable = [
        'title',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'course_id', 'order', 'duration', 'is_locked'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
