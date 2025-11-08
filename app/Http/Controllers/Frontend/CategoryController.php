<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $CategoryService;
    public function __construct(CategoryService $CategoryService)
    {
        $this->CategoryService = $CategoryService;
    }
    public function index()
    {
        $categories = $this->CategoryService->getCategories();
        return view('Frontend.categories.index', compact('categories'));
    }
    public function showCategoryCourses($slug)
    {
        $category = $this->CategoryService->getCategoryCourses($slug);
        return view('Frontend.categories.show', compact('category'));
    }
}
