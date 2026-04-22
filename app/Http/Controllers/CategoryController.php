<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Blog;
use App\Models\Page;
use App\Models\User;
use App\Models\Category;
use App\Service\SeoService;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    public function index(Request $request)
    {

        $data = Page::whereSlug('categories')->firstOrFail();

        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);

            return view('frontend.category.index')->with('category', $data);
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $slug)
    {
        $data = Category::whereSlug($slug)->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            return view('frontend.category.show')->with('category', $data);
        } else {
            abort(404);
        }
    }
}
