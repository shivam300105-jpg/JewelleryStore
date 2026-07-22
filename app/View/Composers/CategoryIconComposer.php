<?php

namespace App\View\Composers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryIconComposer
{
    public function compose(View $view)
    {
        // name => image path ka map bana raha hai, taaki blade mein easily lookup ho sake
        $categoryImages = Category::query()
            ->where('is_active', true)
            ->pluck('image', 'name');

        $view->with('categoryImages', $categoryImages);
    }
}