<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use App\Models\HolidayCalendar;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;



class HolidayCalendarController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:holiday-calendar-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:holiday-calendar-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:holiday-calendar-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:holiday-calendar-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $query = HolidayCalendar::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('title', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'title',  'slug',  'photo', 'status', 'holiday_year')->latest()->paginate($limit);
            }

            return view('backend.common.holiday_calendars.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.holiday_calendars.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:holiday_calendars,title',
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'type' => 'required',
            'keyword' => 'required',
            'holiday_year' => 'required',
            'holiday_ids.*' => 'required',
            'slug' => 'required|unique:holiday_calendars,slug',
        ]);
        $keyword = $request->keyword;
       
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
       
            $slug = Generate::Bnslug($request->slug);
            $path=url('/calendar/'.$slug);
            $schema = $this->makeSchemaMarkup($request->all(), $path);
           
        try {
            DB::beginTransaction();
            $list = new HolidayCalendar();
            $list->title = $request->title;
            $list->calendar_image_link = $request->calendar_image_link;
            $list->holiday_year = $request->holiday_year;
            $list->type = $request->type;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($request->has('photo')) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            $list->faqs = json_encode($request->faqs);
            $list->holiday_ids = json_encode($request->holiday_ids);
            $list->meta_title = $request->meta_title ?: $request->title;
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



    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $data = HolidayCalendar::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.holiday_calendars.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:holiday_calendars,title,'.$id,
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'type' => 'required',
            'keyword' => 'required',
            'holiday_year' => 'required',
            'holiday_ids.*' => 'required',
            'slug' => 'required|unique:holiday_calendars,slug,'.$id,
        ]);
         $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
       
            $slug = Generate::Bnslug($request->slug);
            $path=url('/calendar/'.$slug);
            $schema = $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = HolidayCalendar::findOrFail($id);
            $list->title = $request->title;
             $list->type = $request->type;
            $list->calendar_image_link = $request->calendar_image_link;
            $list->holiday_year = $request->holiday_year;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                ImageService::deleteImage($list->photo);
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            $list->faqs = json_encode($request->faqs);
            $list->holiday_ids = json_encode($request->holiday_ids);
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
            $calendar = HolidayCalendar::findOrFail($id);
            ImageService::deleteImage($calendar->photo);
            $calendar->delete();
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
                        "name" => $data['title'] ?? 'Default Holiday Calendar Name',
                        "description" => $data['introduction'] ?? 'Default Calendar Description',
                        "start" => $data['holiday_year'] ?? date('Y-m-d'),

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
