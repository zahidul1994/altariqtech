<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Page;
use App\Models\User;
use App\Models\Organization;
use App\Models\Category;
use App\Service\SeoService;
use Illuminate\Http\Request;


class OrganizationController extends Controller
{
    public function index(Request $request)
    {

        $data = Page::whereSlug('organizations')->firstOrFail();
       $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);

            return view('frontend.organization.index')->with('organization', $data);
        } else {
            abort(404);
        }
    }
    public function show(Request $request, $slug)
    {
        $data = Organization::whereSlug($slug)->firstOrFail();
        $path = $request->path();
        if ($data) {
            $data->increment('views');
            SeoService::showSeo($data, $path);
            $relatedOrganizations = Organization::where('id', '!=', $data->id)->whereType($data->type)->whereStatus(1)->inRandomOrder()->take(6)->get();           
               return view('frontend.organization.show', compact('relatedOrganizations'))->with('organization', $data);
        } else {
            abort(404);
        }
    }
}
