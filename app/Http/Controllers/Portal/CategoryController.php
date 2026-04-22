<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Helpers\Helper;
use App\Models\Category;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;



class CategoryController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:category-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:category-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:category-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Category::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('category_name', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'category_name', 'type', 'slug',  'photo', 'status')->latest()->paginate($limit);
            }

            return view('backend.common.categories.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.categories.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'category_name' => 'required|min:3|max:191|unique:categories,category_name',
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'type' => 'required',
            'slug' => 'required|unique:categories,slug',
        ]);
       $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
          $slug = Generate::Bnslug($request->slug);
            $path=url('/holiday/'.$slug);
            $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = new Category();
            $list->category_name = $request->category_name;
            $list->type = $request->type;
            $list->slug = Generate::Bnslug($request->slug);
            $list->introduction = $request->introduction;
            $list->description = $request->description;
           if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }else {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->category_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema;
            $list->status = $request->status;
            $list->created_user_id  =  Auth::id();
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



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = Category::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.categories.edit');
    }


    public function update(Request $request, $id)
    {
       
        $this->validate($request, [
            'category_name' => 'required|min:3|max:191|unique:categories,category_name,' . $id,
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'type' => 'required',
            'slug' => 'required|unique:categories,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
          $slug = Generate::Bnslug($request->slug);
            $path=url('/category/'.$slug);
            $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = Category::findOrFail($id);
            $list->category_name = $request->category_name;
            $list->type = $request->type;
            $list->slug = Generate::Bnslug($request->slug);
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                ImageService::deleteImage($list->photo);
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            if(filled($request->photo_url)){
                ImageService::deleteImage($list->photo);
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->category_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema;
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
            $category = Category::findOrFail($id);
            ImageService::deleteImage($category->photo);
            $category->delete();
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
   
    public function allCategory()
    {
        try {
            $categories = Category::whereStatus(1)->select('id', 'category_name')->get();
            return response()->json($categories, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
    
    private function makeSchemaMarkup($data, $path)
    {
       
        $faqs = [];
        if (isset($data['faqs']) && is_array($data['faqs'])) {
            foreach ($data['faqs'] as $faq) {
                $faqs[] = [
                    "@type" => "Question",
                    "name" => $faq['question'],
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => $faq['answer']
                    ]
                ];
            }
        }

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
                        "name" => $data['holiday_name'] ?? 'Default Holiday Name',
                        "description" => $data['introduction'] ?? 'Default Holiday Description',
                        "startDate" => $data['holiday_date'] ?? date('Y-m-d'),

                    ]
                ],
                [
                    "@type" => "FAQPage",
                    "mainEntity" => $faqs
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
