<?php

namespace App\Http\Controllers\Portal\Event;

use Exception;
use App\Models\Event;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Service\ImageService;
use Sohibd\Laravelslug\Generate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;



class EventController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:event-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:event-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:event-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:event-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
               $query = Event::with('user');
                $limit = $request->limit;
                $keyword = $request->q;
                if ($keyword) {
                    $query->where('title', 'like', '%' . $keyword . '%');
                }

                return AuthService::authFilter($query)->select('created_user_id', 'id', 'created_at', 'title', 'type', 'slug',  'photo', 'status', 'organizer_phone')->latest()->paginate($limit);
            }

            return view('backend.common.events.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function create()
    {
        return view('backend.common.events.create');
    }
    public function duplicate()
    {
        return view('backend.common.events.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:events,title',
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'organizer' => 'required',
            'organization_ids.*' => 'required',
            'slug' => 'required|unique:events,slug',
        ]);
       
         $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
      $slug = Generate::Bnslug($request->slug);
        try {
            DB::beginTransaction();
            $list = new Event();
            $list->title = $request->title;
            $list->type = $request->type;
            $list->start_date = $request->start_date;
            $list->start_time = $request->start_time;
            $list->end_date = $request->end_date;
            $list->end_time = $request->end_time;
            $list->organizer = $request->organizer;
            $list->entry_fee = $request->entry_fee;
            $list->entry_fee_type = $request->entry_fee_type;
            $list->organizer_phone = $request->organizer_phone;
            $list->organizer_email = $request->organizer_email;
            $list->latitude = $request->latitude;
            $list->longitude = $request->longitude;
            $list->event_address = $request->event_address;
            $list->event_url = $request->event_url;
            $list->slug = $slug;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($request->has('photo')) {
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
            $list->organization_ids = json_encode($request->organization_ids);
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->organization_name;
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
            $data = Event::findOrFail($id);
            return response()->json($data);
        }

        return view('backend.common.events.edit');
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|min:3|max:191|unique:events,title,' . $id,
            'description' => 'required',
            'photo' => 'required',
            'meta_description' => 'required|min:3|max:260',
            'keyword' => 'required',
            'organizer' => 'required',
            'slug' => 'required|unique:events,slug,' . $id,
        ]);
        $keyword = $request->keyword;
        if (is_array($keyword)) {
            $request->merge(['keyword' => implode(',', $keyword)]);
        }
        $slug = Generate::Bnslug($request->slug);
           if( $request->type=="Vote"){
            $path=url('/vote/'.$slug);
           }else{
            $path=url('/event/'.$slug);
           }
      $schema=  $this->makeSchemaMarkup($request->all(), $path);
        try {
            DB::beginTransaction();
            $list = Event::findOrFail($id);
            $list->title = $request->title;
            $list->type = $request->type;
            $list->start_date = $request->start_date;
            $list->start_time = $request->start_time;
            $list->end_date = $request->end_date;
            $list->end_time = $request->end_time;
            $list->organizer = $request->organizer;
            $list->organizer_phone = $request->organizer_phone;
            $list->organizer_email = $request->organizer_email;
            $list->event_address = $request->event_address;
            $list->event_url = $request->event_url;
            $list->slug = $slug;
            $list->entry_fee = $request->entry_fee;
            $list->entry_fee_type = $request->entry_fee_type;
             $list->latitude = $request->latitude;
            $list->longitude = $request->longitude;
            $list->introduction = $request->introduction;
            $list->description = $request->description;
            if ($list->photo !== $request->photo) {
                ImageService::deleteImage($list->photo);
                $list->photo =  ImageService::ajaxImageStore($request->photo);
            }
             $list->organization_ids = json_encode($request->organization_ids);
            $list->faqs = json_encode($request->faqs);
            $list->meta_title = $request->meta_title ?: $request->organization_name;
            $list->meta_description = $request->meta_description;
            $list->keyword = $request->keyword;
            $list->canonical_tag = $request->canonical_tag;
            $list->json_schema = $request->json_schema?:$schema;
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
            $event = Event::findOrFail($id);
            ImageService::deleteImage($event->photo);
            $event->delete();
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



private  function makeSchemaMarkup($data, $path)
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

            $candidates =Organization::whereIn('id', ($data['organization_ids']))->pluck('organization_name')->toArray();
             
            if (isset($data['candidates']) && is_array($data['candidates'])) {
                  foreach ($data['candidates'] as $candidate) {
                        $candidates[] = ["@type" => "Person", "name" => $candidate];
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
                                    "name" => $data['poll_name'] ?? 'Default Poll Name',
                                    "description" => $data['poll_description'] ?? 'Default Poll Description',
                                    "startDate" => $data['start_date'] ?? date('c'),
                                    "endDate" => $data['end_date'] ?? date('c', strtotime('+1 year')),
                                    "candidate" => $candidates,
                                    "resultStatus" => "https://schema.org/ActivePoll"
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

            return $schema;
      


           

  }

}
