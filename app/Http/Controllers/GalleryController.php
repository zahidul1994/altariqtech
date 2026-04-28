<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Service\SeoService;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
       $data = Page::whereSlug('gallery')->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            $galleries= Gallery::whereStatus(1)->whereLanguage(app()->getLocale())->orderBy('created_at', 'desc')->select('id', 'title', 'slug','photo', 'created_at')->paginate(18);
           
            return view('frontend.gallery.index', compact('galleries'))->with('gallery', $data);
        } else {
            abort(404);
        }
    
    }
    public function show(Request $request, $slug)
    {
        $data = Gallery::whereSlug($slug)->whereLanguage(app()->getLocale())->firstOrFail();
        if ($data) {
            $data->increment('views');
            $path = $request->path();
            SeoService::showSeo($data, $path);
        }

        $relatedGalleries = Gallery::whereStatus(1)
            ->whereLanguage(app()->getLocale())
            ->where('id', '!=', $data->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('frontend.gallery.show', compact('relatedGalleries'))
            ->with('gallery', $data);
    }


   
}
