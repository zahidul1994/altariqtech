<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\Disease;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class DiseaseController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:disease-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:disease-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:disease-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:disease-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Disease::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('diseases_name', 'like', '%' . $keyword . '%');
                    $query->orWhere('page_date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'diseases_name', 'slug',  'type', 'status')->latest()->paginate($limit);
            }

            return view('backend.common.diseases.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.diseases.create');
    }
    public function duplicate()
    {
        return view('backend.common.diseases.duplicate');
    }

    public function store(Request $request)
     {   
         $this->validate($request, [
            'diseases_name' => 'required|min:3|max:191|unique:diseases',
            'introduction' => 'required',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'disease_ids.*' => 'required|min:1',
            'slug' => 'required|unique:diseases',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
        $path = $request->page_link ?: url('/disease/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list =new Disease();
            $list->diseases_name = $request->diseases_name;
            $list->disease_ids = json_encode($request->disease_ids);
            $list->medicine_ids = json_encode($request->medicine_ids);
            $list->slug = $slug;
            $list->en_diseases_name = $request->en_diseases_name;
            $list->promotional_url = $request->promotional_url;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            if (filled($request->photo_url)) {
                $list->photo = $request->photo_url;
            }
             $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->diseases_name;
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
            $data = Disease::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.diseases.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'diseases_name' => 'required|min:3|max:191|unique:diseases,diseases_name,' . $id,
            'introduction' => 'required',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'disease_ids.*' => 'required|min:1',
            'slug' => 'required|unique:diseases,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
        $path = $request->page_link ?: url('/disease/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = Disease::findOrFail($id);
            $list->diseases_name = $request->diseases_name;
            $list->en_diseases_name = $request->en_diseases_name;
            $list->promotional_url = $request->promotional_url;
            $list->disease_ids = json_encode($request->disease_ids);
            $list->medicine_ids = json_encode($request->medicine_ids);
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            if (filled($request->photo_url)) {
                $list->photo = $request->photo_url;
            }
             $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->diseases_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema ?: $schema;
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

    public function destroy($id)
    {
        try {
            $disease = Disease::findOrFail($id);
            $disease->delete();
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
                        "name" => $data['diseases_name'] ?? 'Default Disease Name',
                        "description" => $data['introduction'] ?? 'Default Disease Description',
                        "startDate" => $data['created_at'] ?? date('Y-m-d'),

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

    public function allDisease(Request $request)
    {
        try {
            $query = Disease::whereStatus(1);
            $keyword = $request->q;
            if ($keyword) {
                $query->where('diseases_name', 'like', '%' . $keyword . '%');
            }

            $disease = $query->select('id', 'diseases_name')->latest()->get();
            return response()->json($disease, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
