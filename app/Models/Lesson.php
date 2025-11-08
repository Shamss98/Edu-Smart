<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Lesson extends Model
{
    use HasTranslations, HasFactory,  LogsActivity;

    protected $fillable = [
        'section_id',
        'title',
        'content',
        'video',
        'order',
        'duration',
        'image',
        'in_preview'
    ];

    public $translatable = ['title', 'content'];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function user()
    {
        return $this->belongsToMany(User::class, 'student_progress')
            ->withPivot(['submitted_at'])
            ->withTimestamps();
    }
    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['section_id', 'title', 'content', 'video', 'order', 'duration', 'image', 'in_preview'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

}
