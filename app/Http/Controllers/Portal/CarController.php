<?php

namespace App\Http\Controllers\Portal;
use Exception;
use App\Models\Car;
use App\Models\Door;
use App\Models\Brand;
use App\Models\Segment;
use App\Models\BodyType;
use App\Models\Emission;
use App\Models\FuelType;
use App\Models\DriveType;
use App\Models\ModelYear;
use App\Models\WheelType;
use App\Models\ImagePlayer;
use App\Service\CarService;
use App\Models\SeatCapacity;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:car-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:car-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:car-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:car-delete', ['only' => ['destroy']]);
        $this->middleware('permission:car-order-sequence', ['only' => ['brandOrderSequence', 'brandOrderSequenceUpdate']]);
    }
    public function index(Request $request)
    {


        try {
            $User = $this->User;
            $query = Car::with('user');
            $data = AuthService::authFilter($query);
            $data = $data->orderBy('id', 'DESC');
            if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('ev-car-edit')) {
                            $btn = '<a target="_blank" href=' . url('price', $data->slug) . ' class="btn btn-info btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-eye"></i></a>  <a  href=' . route(request()->segment(1) . '.car.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-edit"></i></a>    <a title="Duplicate" href=' . route(request()->segment(1) . '.carDuplicate', (encrypt($data->id))) . ' class="btn btn-primary btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-copy"></i></a>';
                        }
                        $btn .= '</span>';
                        return $btn;
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == 0) {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        } else {
                            return '<div class="form-check form-switch"><input type="checkbox" id="flexSwitchCheckDefault" checked="" onchange="updateStatus(this)" class="form-check-input"  value=' . $data->id . ' /></div>';
                        }
                    })
                    ->addColumn('image', function ($data) {
                        return '<a title="Click for Image Player"  href=' . url(request()->segment(1) . '/image-player', (encrypt($data->id))) . '><img id="demo-test-gallery" class="border-radius-lg shadow " src="' . ($data->image) . '" height="40px" width="40px"  /></a>';
                    })
                    ->rawColumns(['image', 'action', 'status'])
                    ->make(true);
            }
            $breadcrumbs = [
                ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
                ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
                ['name' => 'List'],
            ];

            return view('backend.common.cars.index', compact('breadcrumbs'));
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.ev-car.index'), 'name' => "Car"],
            ['name' => 'Create'],
        ];
          $cars=Car::whereStatus(1)->pluck('car_title','id');
        $brand = Brand::whereStatus(1)->whereBrand_type('All')->pluck('brand_name', 'id');
        $bodyType = BodyType::whereStatus(1)->pluck('body_type_name', 'id');
        $emission = Emission::whereStatus(1)->pluck('emission_name', 'id');
        $seatCapacity = SeatCapacity::whereStatus(1)->pluck('seat_capacity', 'id');
        $wheelType = WheelType::whereStatus(1)->pluck('wheel_type_name', 'id');
        $fuelType = FuelType::whereStatus(1)->pluck('fuel_type_name', 'id');
        $model = ModelYear::whereStatus(1)->pluck('model_year_name', 'model_year_name');
        $door = Door::whereStatus(1)->pluck('door_name', 'id');
        $segment = Segment::whereStatus(1)->pluck('segment_name', 'id');
        $drive = DriveType::whereStatus(1)->pluck('drive_type_name', 'id');
        $props=[];
        $crons=[];
        return view('backend.common.cars.create', compact('cars', 'brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons'));
    }
    


    public function store(Request $request)
    {


        $this->validate($request, [
            'car_title' => 'required|max:198|unique:cars,car_title',
            'slug' => 'required|min:1|max:198|unique:cars,slug',
            'car_name' => 'required',
            'status' => 'required',
            'body_type' => 'required',
            'brand_id' => 'required',
            'model_year' => 'required',
            'ex_showroom_price' => 'required|min:0|max:9999999999|numeric',
            'regular_price' => 'required|min:0|max:9999999999|numeric',
            'offer_price' => 'nullable|numeric|max:9999999999',
            'market_status' => 'required',
             'drive_type' => 'required',
            'meta_title' => 'nullable|max:190',
            'meta_description' => 'nullable|max:190',
            'image' => 'required',
            'fuel_types.*' => 'required',
            'car_ids.*' => 'required',


        ]);

        try {


            DB::beginTransaction();
            $car = new Car();
            $car->car_title = $request->car_title;
            $car->slug = Generate::Bnslug($request->slug);
            $car->car_name = $request->car_name;
            $car->image = $request->image;
            $car->car_type = 'General';
            $car->market_status = $request->market_status;
            $car->ex_showroom_price = $request->ex_showroom_price;
            $car->regular_price = $request->regular_price;
            $car->offer_price = $request->offer_price;
            $car->offer_end_date = $request->offer_end_date;
            $car->brand_id = $request->brand_id;
            $car->body_type = $request->body_type;
            $car->model_year = $request->model_year;
            $car->engines = json_encode(CarService::engines($request));
            $car->transmissions = json_encode(CarService::transmission($request));
            $car->fuel_performances = json_encode(CarService::fuelPerformance($request));
            $car->suspensions = json_encode(CarService::suspension($request));
            $car->wheels_tyres = json_encode(CarService::wheelsTyres($request));
            $car->steerings = json_encode(CarService::steering($request));
            $car->dimension_capacities = json_encode(CarService::dimensionCapacity($request));
            $car->comfort_accessibilities = json_encode(CarService::comfortAccessibility($request));
            $car->interiors = json_encode(CarService::interior($request));
            $car->exterior_features = json_encode(CarService::exteriorFeature($request));
            $car->safety_features = json_encode(CarService::safetyFeature($request));
            $car->entertainment_communications = json_encode(CarService::entertainmentCommunication($request));
            $car->adas_features = json_encode(CarService::adasFeature($request));
            $car->warranty_services = json_encode(CarService::warrantyService($request));
            $car->faqs = json_encode(CarService::makeFaq($request));
            $car->fuel_types = json_encode($request->fuel_types);
            $car->car_ids = json_encode($request->car_ids);
            $car->segment_id = $request->segment_id;
            $car->engine_type = $request->engine_type;
            $car->displacement_cc = $request->displacement_cc;
            $car->cylinder_count = $request->cylinder_count;
            $car->max_power = $request->max_power;
            $car->max_torque = $request->max_torque;
            $car->turbocharger = $request->turbocharger;
            $car->fuel_supply_system = $request->fuel_supply_system;
            $car->emission_id = $request->emission_id;
            $car->gear_count = $request->gear_count;
            $car->Canonical_tag = $request->Canonical_tag;
            $car->publish_date = $request->publish_date ?: date('Y-m-d');
            $car->meta_title = $request->meta_title;
            $car->meta_description = $request->meta_description;
            $car->keyword = $request->keyword;
            $car->json_schema = $request->json_schema;
            $car->introduction = $request->introduction;
            $car->description = $request->description;
            $car->props = json_encode($request->props);
            $car->crons = json_encode($request->crons);
            $car->expert_review = $request->expert_review;
            $car->user_id = $this->User->id;
            $car->created_user_id = $this->User->id;
            $car->updated_user_id = $this->User->id;
            $car->status = $request->status;
            $car->save();
            DB::commit();
            Toastr::success("Car Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.car.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


   

    public function edit($id)
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
            ['name' => 'Create'],
        ];
        try {
            $data = Car::find(decrypt($id));
             $props= json_decode($data->props);
            $crons = json_decode($data->crons);
            $data = $this->carDataDecode($data);
            $cars=Car::whereStatus(1)->pluck('car_title','id');
            $brand = Brand::whereStatus(1)->whereBrand_type('All')->pluck('brand_name', 'id');
            $bodyType = BodyType::whereStatus(1)->pluck('body_type_name', 'id');
            $emission = Emission::whereStatus(1)->pluck('emission_name', 'id');
            $seatCapacity = SeatCapacity::whereStatus(1)->pluck('seat_capacity', 'id');
            $wheelType = WheelType::whereStatus(1)->pluck('wheel_type_name', 'id');
            $fuelType = FuelType::whereStatus(1)->pluck('fuel_type_name', 'id');
            $model = ModelYear::whereStatus(1)->pluck('model_year_name', 'model_year_name');
            $door = Door::whereStatus(1)->pluck('door_name', 'id');
            $segment = Segment::whereStatus(1)->pluck('segment_name', 'id');
            $drive = DriveType::whereStatus(1)->pluck('drive_type_name', 'id');
            return view('backend.common.cars.edit', compact('brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons', 'cars'))->with('data', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function duplicate($id)
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
            ['name' => 'Create'],
        ];
        try {
            $data = Car::find(decrypt($id));
             $props= json_decode($data->props);
            $crons = json_decode($data->crons);
            $data = $this->carDataDecode($data);
            $brand = Brand::whereStatus(1)->whereBrand_type('All')->pluck('brand_name', 'id');
            $bodyType = BodyType::whereStatus(1)->pluck('body_type_name', 'id');
            $emission = Emission::whereStatus(1)->pluck('emission_name', 'id');
            $seatCapacity = SeatCapacity::whereStatus(1)->pluck('seat_capacity', 'id');
            $wheelType = WheelType::whereStatus(1)->pluck('wheel_type_name', 'id');
            $fuelType = FuelType::whereStatus(1)->pluck('fuel_type_name', 'id');
            $model = ModelYear::whereStatus(1)->pluck('model_year_name', 'model_year_name');
            $door = Door::whereStatus(1)->pluck('door_name', 'id');
            $segment = Segment::whereStatus(1)->pluck('segment_name', 'id');
            $drive = DriveType::whereStatus(1)->pluck('drive_type_name', 'id');
              $cars=Car::whereStatus(1)->pluck('car_title','id');
            return view('backend.common.cars.duplicate', compact('brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons', 'cars'))->with('data', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public static function carDataDecode($data){
        $engines = json_decode($data->engines);
            $data['engine_type'] = $engines->engine_type;
            $data['engine_displacement'] = $engines->engine_displacement;
            $data['cylinder_count'] = $engines->cylinder_count;
            $data['max_power'] = $engines->max_power;
            $data['max_torque'] = $engines->max_torque;
            $data['no_of_cylinders'] = $engines->no_of_cylinders;
            $data['valves_per_cylinder'] = $engines->valves_per_cylinder;
            $data['turbo_charger'] = $engines->turbo_charger;
            $transmissions = json_decode($data->transmissions);
            $data['transmission_type'] = $transmissions->transmission_type;
            $data['gear_box'] = $transmissions->gear_box;
            $data['drive_type'] = $transmissions->drive_type;
            $fuelPerformances = json_decode($data->fuel_performances);
            $data['fuel_types'] = json_decode($data->fuel_types);
            $data['mileage_arai'] = $fuelPerformances->mileage_arai;
            $data['fuel_tank_capacity'] = $fuelPerformances->fuel_tank_capacity;
            $data['emission_standard'] = $fuelPerformances->emission_standard;
            $data['fuel_supply_system'] = $fuelPerformances->fuel_supply_system;
            $data['top_speed'] = $fuelPerformances->top_speed??'0';
            $suspensions = json_decode($data->suspensions);
            $data['front_suspension'] = $suspensions->front_suspension;
            $data['rear_suspension']   = $suspensions->rear_suspension;
            $data['front_brake_type']  = $suspensions->front_brake_type;
            $data['rear_brake_type']   = $suspensions->rear_brake_type;
            $data['brake_assist']      = $suspensions->brake_assist;
            $data['abs']               = $suspensions->abs;
            $data['ebd']               = $suspensions->ebd;
            $wheelsTyres = json_decode($data->wheels_tyres);
            $data['front_wheel_type'] = $wheelsTyres->front_wheel_type ??'';
            $data['rear_wheel_type'] = $wheelsTyres->rear_wheel_type ??'';
            $data['wheel_size'] = $wheelsTyres->wheel_size;
            $data['tyre_size'] = $wheelsTyres->tyre_size;
            $data['tyre_type'] = $wheelsTyres->tyre_type;
            $steerings = json_decode($data->steerings);
            $data['steering_column'] = $steerings->steering_column;
            $data['turning_radius'] = $steerings->turning_radius;
            $dimensions = json_decode($data->dimension_capacities);
            $data['length'] = $dimensions->length;
            $data['width'] = $dimensions->width;
            $data['height'] = $dimensions->height;
            $data['wheel_base'] = $dimensions->wheel_base;
            $data['boot_space'] = $dimensions->boot_space;
            $data['curb_weight'] = $dimensions->curb_weight;
            $data['boot_space'] = $dimensions->boot_space;
            $data['no_of_door'] = $dimensions->no_of_door;
            $data['seating_capacity'] = $dimensions->seating_capacity;
            $data['weight'] = $dimensions->weight??'0';
            $data['ground_clearance'] = $dimensions->ground_clearance??'0';
            $comfortAccessibilities = json_decode($data->comfort_accessibilities)?:'[]';
            $data['power_steering'] = $comfortAccessibilities->power_steering;
            $data['air_conditioner'] = $comfortAccessibilities->air_conditioner;
            $data['heater'] = $comfortAccessibilities->heater;
            $data['adjustable_steering'] = $comfortAccessibilities->adjustable_steering;
            $data['height_adjustable_driver_seat'] = $comfortAccessibilities->height_adjustable_driver_seat;
            $data['ventilated_seats'] = $comfortAccessibilities->ventilated_seats;
            $data['electric_adjustable_seats'] = $comfortAccessibilities->electric_adjustable_seats;
            $data['automatic_climate_control'] = $comfortAccessibilities->automatic_climate_control;
            $data['air_quality_control'] = $comfortAccessibilities->air_quality_control;
            $data['accessory_power_outlet'] = $comfortAccessibilities->accessory_power_outlet;
            $data['rear_reading_lamp'] = $comfortAccessibilities->rear_reading_lamp;
            $data['rear_seat_headrest'] = $comfortAccessibilities->rear_seat_headrest;
            $data['adjustable_headrest'] = $comfortAccessibilities->adjustable_headrest;
            $data['rear_seat_centre_arm_rest'] = $comfortAccessibilities->rear_seat_centre_arm_rest;
            $data['height_adjustable_front_seat_belts'] = $comfortAccessibilities->height_adjustable_front_seat_belts;
            $data['rear_ac_vents'] = $comfortAccessibilities->rear_ac_vents;
            $data['cruise_control'] = $comfortAccessibilities->cruise_control;
            $data['parking_sensors'] = $comfortAccessibilities->parking_sensors;
            $data['foldable_rear_seat'] = $comfortAccessibilities->foldable_rear_seat;
            $data['engine_start_stop'] = $comfortAccessibilities->engine_start_stop;
            $data['usb_charger'] = $comfortAccessibilities->usb_charger;
            $data['central_console_armrest'] = $comfortAccessibilities->central_console_armrest;
            $data['tailgate_ajar_warning'] = $comfortAccessibilities->tailgate_ajar_warning;
            $data['hands_free_tailgate'] = $comfortAccessibilities->hands_free_tailgate;
            $data['gear_shift_indicator'] = $comfortAccessibilities->gear_shift_indicator;
            $data['luggage_hook_net'] = $comfortAccessibilities->luggage_hook_net;
            $data['battery_saver'] = $comfortAccessibilities->battery_saver;
            $data['idle_start_stop_system'] = $comfortAccessibilities->idle_start_stop_system;
            $data['automatic_headlamps'] = $comfortAccessibilities->automatic_headlamps;
            $data['follow_me_home_headlamps'] = $comfortAccessibilities->follow_me_home_headlamps;
            $data['additional_features'] = $comfortAccessibilities->additional_features;
            $interiors = json_decode($data->interiors);
            $data['tachometer'] = $interiors->tachometer;
            $data['leather_wrapped_steering_wheel'] = $interiors->leather_wrapped_steering_wheel;
            $data['leather_wrap_gear_shift_selector'] = $interiors->leather_wrap_gear_shift_selector;
            $data['glove_box'] = $interiors->glove_box;
            $data['cigarette_lighter'] = $interiors->cigarette_lighter;
            $data['folding_table_rear'] = $interiors->folding_table_rear;
            $data['additional_features'] = $interiors->additional_features;
            $data['digital_cluster'] = $interiors->digital_cluster;
            $data['digital_cluster_size'] = $interiors->digital_cluster_size;
            $data['upholstery'] = $interiors->upholstery;
            $exteriorFeatures = json_decode($data->exterior_features);
            $data['adjustable_headlamps'] = $exteriorFeatures->adjustable_headlamps;
            $data['rain_sensing_wiper'] = $exteriorFeatures->rain_sensing_wiper;
            $data['rear_window_wiper'] = $exteriorFeatures->rear_window_wiper;
            $data['rear_window_washer'] = $exteriorFeatures->rear_window_washer;
            $data['rear_window_defogger'] = $exteriorFeatures->rear_window_defogger;
            $data['wheel_covers'] = $exteriorFeatures->wheel_covers;
            $data['alloy_wheels'] = $exteriorFeatures->alloy_wheels;
            $data['rear_spoiler'] = $exteriorFeatures->rear_spoiler;
            $data['integrated_antenna'] = $exteriorFeatures->integrated_antenna;
            $data['chrome_grille'] = $exteriorFeatures->chrome_grille;
            $data['chrome_garnish'] = $exteriorFeatures->chrome_garnish;
            $data['halogen_headlamps'] = $exteriorFeatures->halogen_headlamps;
            $data['cornering_headlamps'] = $exteriorFeatures->cornering_headlamps;
            $data['roof_rails'] = $exteriorFeatures->roof_rails;
            $data['fog_lights'] = $exteriorFeatures->fog_lights;
            $data['antenna'] = $exteriorFeatures->antenna;
            $data['convertible_top'] = $exteriorFeatures->convertible_top;
            $data['sunroof'] = $exteriorFeatures->sunroof;
            $data['led_drls'] = $exteriorFeatures->led_drls;
            $data['led_headlamps'] = $exteriorFeatures->led_headlamps;
            $data['led_taillights'] = $exteriorFeatures->led_taillights;
            $safetyFeatures = json_decode($data->safety_features);
            $data['anti_lock_braking_system'] = $safetyFeatures->anti_lock_braking_system;
            $data['central_locking'] = $safetyFeatures->central_locking;
            $data['child_safety_locks'] = $safetyFeatures->child_safety_locks;
            $data['no_of_airbags'] = $safetyFeatures->no_of_airbags;
            $data['driver_airbag'] = $safetyFeatures->driver_airbag;
            $data['passenger_airbag'] = $safetyFeatures->passenger_airbag;
            $data['side_airbag'] = $safetyFeatures->side_airbag;
            $data['rear_side_airbag'] = $safetyFeatures->rear_side_airbag;
            $data['curtain_airbag'] = $safetyFeatures->curtain_airbag;
            $data['seat_belt_warning'] = $safetyFeatures->seat_belt_warning;
            $data['door_ajar_warning'] = $safetyFeatures->door_ajar_warning;
            $data['tyre_pressure_monitoring'] = $safetyFeatures->tyre_pressure_monitoring;
            $data['engine_immobilizer'] = $safetyFeatures->engine_immobilizer;
            $data['electronic_stability_control'] = $safetyFeatures->electronic_stability_control;
            $data['rear_camera'] = $safetyFeatures->rear_camera;
            $data['speed_alert'] = $safetyFeatures->speed_alert;
            $data['speed_sensing_auto_door_lock'] = $safetyFeatures->speed_sensing_auto_door_lock;
            $data['knee_airbags'] = $safetyFeatures->knee_airbags;
            $data['isofix_child_seat_mounts'] = $safetyFeatures->isofix_child_seat_mounts;
            $data['heads_up_display'] = $safetyFeatures->heads_up_display;
            $data['pretensioners_force_limiter_seatbelts'] = $safetyFeatures->pretensioners_force_limiter_seatbelts;
            $data['hill_assist'] = $safetyFeatures->hill_assist;
            $data['three_sixty_view_camera'] = $safetyFeatures->three_sixty_view_camera;
            $data['global_ncap_safety_rating'] = $safetyFeatures->global_ncap_safety_rating;
            $data['e_call_i_call'] = $safetyFeatures->e_call_i_call;
            $data['sos_emergency_assistance'] = $safetyFeatures->sos_emergency_assistance;
            $data['sos_button'] = $safetyFeatures->sos_button;
            $data['car_ids'] = json_decode($data->car_ids);
             return $data;
    }


    public function update(Request $request, $id)
    {
             

         $this->validate($request, [
            'car_title' => 'required|max:198|unique:cars,car_title,' . $id,
            'slug' => 'required|min:1|max:198|unique:cars,slug,' . $id,
            'car_name' => 'required',
            'status' => 'required',
            'body_type' => 'required',
            'brand_id' => 'required',
            'model_year' => 'required',
              'ex_showroom_price' => 'required|min:0|max:9999999999|numeric',
            'regular_price' => 'required|min:0|max:9999999999|numeric',
            'offer_price' => 'nullable|numeric|max:9999999999',
            'market_status' => 'required',
            'drive_type' => 'required',
            'image' => 'required',
            'fuel_type.*' => 'required',
            'car_ids.*' => 'required',
            'props.*' => 'required',
            'crons.*' => 'required',
        ]);


        try {


            DB::beginTransaction();
            $car = Car::find($id);
            $car->car_title = $request->car_title;
            $car->slug = Generate::Bnslug($request->slug);
            $car->car_name = $request->car_name;
            $car->image = $request->image;
            $car->market_status = $request->market_status;
            $car->ex_showroom_price = $request->ex_showroom_price;
            $car->regular_price = $request->regular_price;
            $car->offer_price = $request->offer_price;
            $car->offer_end_date = $request->offer_end_date;
            $car->brand_id = $request->brand_id;
            $car->body_type = $request->body_type;
            $car->model_year = $request->model_year;
            $car->engines = json_encode(CarService::engines($request));
            $car->transmissions = json_encode(CarService::transmission($request));
            $car->fuel_performances = json_encode(CarService::fuelPerformance($request));
            $car->suspensions = json_encode(CarService::suspension($request));
            $car->wheels_tyres = json_encode(CarService::wheelsTyres($request));
            $car->steerings = json_encode(CarService::steering($request));
            $car->dimension_capacities = json_encode(CarService::dimensionCapacity($request));
            $car->comfort_accessibilities = json_encode(CarService::comfortAccessibility($request));
            $car->interiors = json_encode(CarService::interior($request));
            $car->exterior_features = json_encode(CarService::exteriorFeature($request));
            $car->safety_features = json_encode(CarService::safetyFeature($request));
            $car->entertainment_communications = json_encode(CarService::entertainmentCommunication($request));
            $car->adas_features = json_encode(CarService::adasFeature($request));
            $car->warranty_services = json_encode(CarService::warrantyService($request));
            $car->image_slider = json_encode(CarService::slider($request));
            $car->fuel_types = json_encode($request->fuel_types);
            $car->car_ids = json_encode($request->car_ids);
            $car->faqs = json_encode(CarService::makeFaq($request));
            $car->segment_id = $request->segment_id;
            $car->engine_type = $request->engine_type;
            $car->displacement_cc = $request->displacement_cc;
            $car->cylinder_count = $request->cylinder_count;
            $car->max_power = $request->max_power;
            $car->max_torque = $request->max_torque;
            $car->turbocharger = $request->turbocharger;
            $car->fuel_supply_system = $request->fuel_supply_system;
            $car->emission_id = $request->emission_id;
            $car->gear_count = $request->gear_count;
            $car->Canonical_tag = $request->Canonical_tag;
            $car->publish_date = $request->publish_date ?: date('Y-m-d');
            $car->meta_title = $request->meta_title;
            $car->meta_description = $request->meta_description;
            $car->keyword = $request->keyword;
            $car->json_schema = $request->json_schema;
            $car->introduction = $request->introduction;
            $car->description = $request->description;
            $car->props = json_encode($request->props);
            $car->crons = json_encode($request->crons);
            $car->expert_review = $request->expert_review;
            $car->user_id = $this->User->id;
            $car->created_user_id = $this->User->id;
            $car->updated_user_id = $this->User->id;
            $car->status = $request->status;
            $car->save();
            DB::commit();
            Toastr::success("Car Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.car.index');
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public function destroy(Car  $category)
    {
        //
    }
    public function updateStatus(Request $request)
    {
        $category = Car::findOrFail($request->id);
        $category->status = $request->status;
        $category->updated_user_id = Auth::id();
        if ($category->save()) {
            return 1;
        }
        return 0;
    }

public function imagePlayer($id)
    {
        $player = ImagePlayer::whereCarId(decrypt($id))->first();
        if (empty($player)) {
           $player =  CarService::imagePlayerCreate(decrypt($id));
        }
         $car=Car::find(decrypt($id))->select('car_title','id','slug')->first();

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
            ['name' => 'Image Player'],
        ];
         
        return view('backend.common.cars.image_player', compact('breadcrumbs','car'))->with('data', $player);
    }

    public function imagePlayerStore(Request $request, $id)
    {
        $this->validate($request, [
            'hight_light_text.*' => 'required',
            'hight_light_photo.*' => 'required',
        ]);
        try {
            $player = ImagePlayer::find($request->id);
            $player->high_light_views = json_encode(CarService::gallery($request));
            $player->three_sixty_views = json_encode($request->three_sixty_photo);
            $player->interior_views = json_encode($request->interior_photo);
            $player->exterior_views = json_encode($request->exterior_photo);
            $player->close_up_views = json_encode($request->close_up_photo);
            $player->short_views = json_encode($request->short_photo);
            $player->gallery_views = json_encode($request->gallery_photo);
            $player->save();
            Toastr::success("Image Player Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.car.index');
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }
    
    
}
