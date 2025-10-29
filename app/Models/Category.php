<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory, HasTranslations;
    protected $fillable = ['name', 'slug','description', 'image', 'is_active'];

    public $translatable = ['name', 'description'];


    // protected $casts = [
    //     'name' => 'array',
    //     'description' => 'array',
    // ];

}
