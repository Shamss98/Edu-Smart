<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Course extends Model
{
    use HasFactory , HasTranslations, LogsActivity;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'image',
        'level',
        'duration',
        'is_published',
        'slug',
    ];

    public $translatable = [
        'title',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments')
        ->withPivot(['enrolled_at', 'status', 'progress'])
        ->withTimestamps();
    }
    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'description', 'category_id', 'image', 'level', 'duration', 'is_published', 'slug'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
