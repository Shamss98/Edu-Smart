<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getCategories()
    {
        $categories = Category::where('is_active', true)
            ->latest()
            ->paginate(9);

        return $categories;
    }

    public function getCategoryCourses($slug)
    {
       $category = Category::where('slug', $slug)->with('courses')->firstOrFail();
        return $category;
    }
}
