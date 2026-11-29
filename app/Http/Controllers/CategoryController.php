<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        abort_if(! $category->is_active, 404);

        return view('categories.show', ['category' => $category]);
    }
}
