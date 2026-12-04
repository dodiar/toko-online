<?php

namespace App\Http\View;

use App\Models\Category;
use Illuminate\View\View;

class CategoryComposer
{
    public function compose(View $view): void
    {
        $view->with('navigationCategories', Category::orderBy('name')->get());
    }
}
