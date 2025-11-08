<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Category extends Model
{
    use HasFactory, HasTranslations, LogsActivity;
    protected $fillable = ['name', 'slug','description', 'image', 'is_active', 'quantity'];

    public $translatable = ['name', 'description'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

        public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'slug', 'description', 'image', 'is_active', 'quantity'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
