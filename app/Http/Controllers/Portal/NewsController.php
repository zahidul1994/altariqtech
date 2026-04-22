<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\News;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class NewsController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:news-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:news-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:news-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:news-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = News::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('title', 'like', '%' . $keyword . '%');
                    $query->orWhere('page_date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'title', 'slug',  'photo', 'status')->latest()->paginate($limit);
            }

            return view('backend.common.news.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.news.create');
    }
    public function duplicate()
    {
        return view('backend.common.news.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:news,title',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'publish_date' => 'required',
            'keyword' => 'required',
            'category_ids.*' => 'required|min:1',
            'slug' => 'required|unique:news,slug',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

        $slug = Generate::Bnslug($request->slug);
        $path = url('/news/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = new News();
            $list->title = $request->title;
            $list->category_ids = json_encode($request->category_ids);
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            $list->publish_date = $request->publish_date;
            if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            } else {
                $list->photo = $request->photo_url;
            }
           
            $list->meta_title = $request->meta_title ?: $request->title;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
            $list->status = $request->status;
            $list->country_id = $request->country_id;
            $list->division_id = $request->division_id;
            $list->district_id = $request->district_id;
            $list->thana_id = $request->thana_id;
            $list->created_user_id  =  Auth::id();
            $list->updated_user_id  =  Auth::id();
            $list->save();

            DB::commit();
            return response()->json([
                'success' => true,

            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = News::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.news.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:news,title,' . $id,
            'publish_date' => 'required',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'category_ids.*' => 'required|min:1',
            'slug' => 'required|unique:news,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
        $path = $request->page_link ?: url('/news/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = News::findOrFail($id);
            $list->title = $request->title;
           $list->category_ids = json_encode($request->category_ids);
            $list->slug = $slug;
            $list->publish_date = $request->publish_date;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            if (filled($request->photo_url)) {
               $list->photo = $request->photo_url;
            }

            $list->country_id = $request->country_id;
            $list->division_id = $request->division_id;
            $list->district_id = $request->district_id;
            $list->thana_id = $request->thana_id;
            $list->meta_title = $request->meta_title ?: $request->title;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
            $list->status = $request->status;
            $list->updated_user_id  =  Auth::id();
            $list->save();
            DB::commit();
            return response()->json([
                'success' => true,

            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $news = News::findOrFail($id);
            $news->delete();
            return response()->json([
                'success' => true,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    

    private function makeSchemaMarkup($data, $path)
    {

        

        $schema = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "WebPage",
                    "@id" => $path,
                    "url" => $path,
                    "name" => $data['meta_title'] ?? 'Default Title',
                    "description" => $data['meta_description'] ?? 'Default Description',
                    "inLanguage" => "bn",
                    "mainEntity" => [
                        "@type" => "WebPage",
                        "name" => $data['title'] ?? 'Default News Name',
                        "description" => $data['introduction'] ?? 'Default News Description',
                        "startDate" => $data['pub_date'] ?? date('Y-m-d'),

                    ]
                ],
                
                [
                    "@type" => "Organization",
                    "name" => "SohiBD",
                    "url" => url('/'),
                    "logo" => [
                        "@type" => "ImageObject",
                        "url" => url('/storage/uploads/logo.svg')
                    ]
                ]
            ]
        ];

        return json_encode($schema);
    }
}
