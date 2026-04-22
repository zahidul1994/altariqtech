<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Holiday;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class HolidayController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

       $this->middleware('permission:holiday-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:holiday-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:holiday-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:holiday-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = Holiday::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('holiday_name', 'like', '%' . $keyword . '%');
                    $query->orWhere('holiday_date', 'like', '%' . $keyword . '%')
                        ->orWhereDate('holiday_date', $keyword);

                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'holiday_name', 'type','holiday_date', 'slug',  'photo', 'status')->orderBy('holiday_date','desc')->paginate($limit);
            }

            return view('backend.common.holidays.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.holidays.create');
    }
    public function duplicate()
    {
        return view('backend.common.holidays.duplicate');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'holiday_name' => 'required|min:3|max:191',
            'holiday_date' => 'required|unique:holidays,holiday_date',
            'description' => 'required',
             'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'type' => 'required',
            'holiday_note' => 'nullable|max:100',
            'slug' => 'required|unique:holidays,slug',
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
            $list = new Holiday();
            $list->holiday_name = $request->holiday_name;
            $list->type = $request->type;
            $list->holiday_note = $request->holiday_note;
            $list->holiday_date = $request->holiday_date;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if (filled($request->photo)) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }else {
                $list->photo = $request->photo_url;
            }
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->organization_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema?:$schema;
            $list->status = $request->status;
            $list-> dependent_on_moon = $request->dependent_on_moon;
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
            $data = Holiday::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.holidays.edit');
    }


    public function update(Request $request, $id)
    {
         $this->validate($request, [
            'holiday_name' => 'required|min:3|max:191',
            'holiday_date' => 'required|unique:holidays,holiday_date,'.$id,
            'description' => 'required',
             'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'holiday_note' => 'nullable|max:100',
            'type' => 'required',
            'slug' => 'required|unique:holidays,slug,'.$id,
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
            $list = Holiday::findOrFail($id);
            $list->holiday_name = $request->holiday_name;
            $list->type = $request->type;
            $list->holiday_note = $request->holiday_note;
            $list->holiday_date = $request->holiday_date;
            $list->slug = $slug;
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
            $list->meta_title = $request->meta_title ?: $request->organization_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema?:$schema;
            $list->status = $request->status;
            $list-> dependent_on_moon = $request->dependent_on_moon;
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
            $holiday = Holiday::findOrFail($id);
            ImageService::deleteImage($holiday->photo);
            $holiday->delete();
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

public function allHoliday()
    {
        try {
            $organizations = Holiday::whereStatus(1)->select('id', 'holiday_date')->orderBy('holiday_date','asc')->get();
            return response()->json($organizations, 200);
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
