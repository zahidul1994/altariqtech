<?php

namespace App\Http\Controllers\Portal;

use Exception;
use App\Models\Medicine;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class MedicineController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:medicine-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:medicine-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:medicine-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:medicine-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Medicine::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('medicine_name', 'like', '%' . $keyword . '%');
                    $query->orWhere('page_date', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'medicine_name', 'slug',  'type', 'status','medicine_type')->latest()->paginate($limit);
            }

            return view('backend.common.medicines.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.medicines.create');
    }
    public function duplicate()
    {
        return view('backend.common.medicines.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'medicine_name' => 'required|min:3|max:191|unique:medicines,medicine_name',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'medicine_type' => 'required|min:1',
            'type' => 'required|min:1',
             'target_group' => 'required|min:1',
            'slug' => 'required|unique:medicines,slug',
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }

        $slug = Generate::Bnslug($request->slug);
        $path = url('/medicine/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);

        try {
            DB::beginTransaction();
            $list = new Medicine();
            $list->medicine_name = $request->medicine_name;
            $list->slug = $slug;
             $list->target_group = $request->target_group;
            $list->type = $request->type;
            $list->medicine_type = $request->medicine_type;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
           if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            } else {
                $list->photo = $request->photo_url;
            }
             $list->faqs = json_encode($request->faqs);
            $list->en_medicine_name = $request->en_medicine_name;
            $list->promotional_url = $request->promotional_url;
            $list->meta_title = $request->meta_title ?: $request->medicine_name;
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
            $data = Medicine::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.medicines.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'medicine_name' => 'required|min:3|max:191|unique:medicines,medicine_name,' . $id,
            'medicine_type' => 'required',
            'description' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'type' => 'required|min:1',
            'target_group' => 'required|min:1',
            'slug' => 'required|unique:medicines,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
        $path = $request->page_link ?: url('/medicine/' . $slug);
        $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = Medicine::findOrFail($id);
            $list->medicine_name = $request->medicine_name;
            $list->type = $request->type;
            $list->target_group = $request->target_group;
            $list->medicine_type = $request->medicine_type;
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
            $list->en_medicine_name = $request->en_medicine_name;
            $list->promotional_url = $request->promotional_url;
            $list->meta_title = $request->meta_title ?: $request->medicine_name;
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
            $medicine = Medicine::findOrFail($id);
            $medicine->delete();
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
                        "name" => $data['medicine_name'] ?? 'Default Medicine Name',
                        "description" => $data['introduction'] ?? 'Default Medicine Description',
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

    public function allMedicine()
    {
        try {
            $query = Medicine::whereStatus(1);
           $medicine= $query->select('id', 'medicine_name')->latest()->get();
             return response()->json($medicine, 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
