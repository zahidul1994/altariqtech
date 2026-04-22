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
use App\Models\MotorType;
use App\Models\WheelType;
use App\Models\ImagePlayer;
use App\Service\EvCarService;
use App\Models\SeatCapacity;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Models\TransmissionType;
use Sohibd\Laravelslug\Generate;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class EvCarController extends Controller
{
    private $User;
    function __construct()
    {

        $this->middleware(function ($request, $next) {
            $this->User = Auth::user();
            return $next($request);
        });

        $this->middleware('permission:ev-car-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:ev-car-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ev-car-edit', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:ev-car-delete', ['only' => ['destroy']]);
        $this->middleware('permission:ev-car-order-sequence', ['only' => ['brandOrderSequence', 'brandOrderSequenceUpdate']]);
    }
    public function index(Request $request)
    {


        try {
            $User = $this->User;
            $query = Car::with('user');
            $data = AuthService::authFilter($query);
            $data = $data->where('car_type', 'EV')->latest();
            if ($request->ajax()) {
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) use ($User) {
                        $btn = '';
                        if ($User->can('car-edit')) {
                            $btn = '<a target="_blank" href=' . url('ev-price', $data->slug) . ' class="btn btn-info btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-eye"></i></a>  <a  href=' . route(request()->segment(1) . '.ev-car.edit', (encrypt($data->id))) . ' class="btn btn-success btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-edit"></i></a>    <a title="Duplicate" href=' . route(request()->segment(1) . '.evCarDuplicate', (encrypt($data->id))) . ' class="btn btn-primary btn-sm waves-effect" style="width:50px; padding: 8px;"><i class="fa fa-copy"></i></a>';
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
                ['link' => route(request()->segment(1) . '.ev-car.index'), 'name' => "EV Car"],
                ['name' => 'List'],
            ];

            return view('backend.common.ev_cars.index', compact('breadcrumbs'));
        } catch (Exception $e) {
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }


    public function create()
    {
        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
            ['name' => 'Create'],
        ];
        $motorType = MotorType::whereStatus(1)->pluck('motor_type_name', 'id');
        $transmissionType = TransmissionType::whereStatus(1)->pluck('transmission_type_name', 'id');
        $cars = Car::whereStatus(1)->pluck('car_title', 'id');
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
        $props = [];
        $crons = [];

        return view('backend.common.ev_cars.create', compact('cars', 'brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons', 'motorType', 'transmissionType'));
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
            'electric_type' => 'required',


        ]);

        try {


            DB::beginTransaction();
            $car = new Car();
            $car->car_title = $request->car_title;
            $car->slug = Generate::Bnslug($request->slug);
            $car->car_name = $request->car_name;
            $car->image = $request->image;
            $car->car_type = 'Ev';
            $car->market_status = $request->market_status;
            $car->ex_showroom_price = $request->ex_showroom_price;
            $car->regular_price = $request->regular_price;
            $car->offer_price = $request->offer_price;
            $car->offer_end_date = $request->offer_end_date;
            $car->brand_id = $request->brand_id;
            $car->motor_type = $request->motor_type;
            $car->body_type = $request->body_type;
            $car->model_year = $request->model_year;
            $car->fuel_performances = json_encode(EvCarService::motorPerformance($request));
            $car->battery_chargers = json_encode(EvCarService::batteryCharger($request));
            $car->engines = json_encode(EvCarService::rangeEfficiency($request));
            $car->transmissions = json_encode(EvCarService::transmission($request));
            $car->dimension_capacities = json_encode(EvCarService::dimensionCapacity($request));
            $car->suspensions = json_encode(EvCarService::suspension($request));
            $car->wheels_tyres = json_encode(EvCarService::wheelsTyres($request));
            $car->steerings = json_encode(EvCarService::steering($request));
            $car->exterior_features = json_encode(EvCarService::exteriorFeature($request));
            $car->interiors = json_encode(EvCarService::interior($request));
            $car->infotainment_conductivities = json_encode(EvCarService::infotainmentConnectivity($request));
            $car->comfort_accessibilities = json_encode(EvCarService::comfortAccessibility($request));
            $car->safety_features = json_encode(EvCarService::safetyFeature($request));
            $car->instrument_clusters = json_encode(EvCarService::instrumentCluster($request));
            $car->lighting_visibilities = json_encode(EvCarService::lightingVisibility($request));
            $car->warranty_services = json_encode(EvCarService::warrantyService($request));
            $car->faqs = json_encode(EvCarService::makeFaq($request));
            $car->fuel_types = json_encode($request->fuel_types);
            $car->car_ids = json_encode($request->car_ids);
            $car->segment_id = $request->segment_id;
            $car->engine_type = $request->engine_type;
            $car->electric_type = $request->electric_type;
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
            Toastr::success("Ev Car Created Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.ev-car.index');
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
            ['link' => route(request()->segment(1) . '.ev-car.index'), 'name' => "Ev Car"],
            ['name' => 'Edit'],
        ];
        try {
            $data = Car::find(decrypt($id));
            $props = json_decode($data->props);
            $crons = json_decode($data->crons);
            $data = $this->carDataDecode($data);
            $motorType = MotorType::whereStatus(1)->pluck('motor_type_name', 'id');
            $transmissionType = TransmissionType::whereStatus(1)->pluck('transmission_type_name', 'id');
            $cars = Car::whereStatus(1)->pluck('car_title', 'id');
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
            return view('backend.common.ev_cars.edit', compact('brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons', 'cars', 'motorType', 'transmissionType'))->with('data', $data);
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
            $props = json_decode($data->props);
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
            $cars = Car::whereStatus(1)->pluck('car_title', 'id');
            return view('backend.common.cars.duplicate', compact('brand', 'bodyType', 'breadcrumbs', 'emission', 'seatCapacity', 'door', 'wheelType', 'fuelType', 'model', 'segment', 'drive', 'props', 'crons', 'cars'))->with('data', $data);
        } catch (Exception $e) {
            DB::rollBack();
            Toastr::error($e->getMessage(), "Error");
            return back();
        }
    }

    public static function carDataDecode($data)
    {
        $batteryChargers = json_decode($data->battery_chargers);
        $data['battery_type'] = $batteryChargers->battery_type;
        $data['name_reference'] = $batteryChargers->name_reference;
        $data['number_of_cells'] = $batteryChargers->number_of_cells;
        $data['battery_capacity'] = $batteryChargers->battery_capacity;
        $data['charging_time_ac'] = $batteryChargers->charging_time_ac;
        $data['charging_time_dc'] = $batteryChargers->charging_time_dc;
        $data['wireless_charging'] = $batteryChargers->wireless_charging;
        $data['charging_port_type'] = $batteryChargers->charging_port_type;
        $data['onboard_charger_capacity'] = $batteryChargers->onboard_charger_capacity;
        $engines = json_decode($data->engines);
        $data['electric_type'] = $data->electric_type;
        $data['certified_range'] = $engines->certified_range;
        $data['real_world_range'] = $engines->real_world_range;
        $data['energy_consumption'] = $engines->energy_consumption;
        $data['regenerative_braking'] = $engines->regenerative_braking;
        $transmissions = json_decode($data->transmissions);
        $data['transmission_type'] = $transmissions->transmission_type;
        $data['gearbox'] = $transmissions->gearbox;
        $data['drive_mode_selector'] = $transmissions->drive_mode_selector;
        $fuelPerformances = json_decode($data->fuel_performances);
        $data['motor_type'] = $data->motor_type;
        $data['electric_range'] = $fuelPerformances->electric_range;
        $data['power_output'] = $fuelPerformances->power_output;
        $data['torque_output'] = $fuelPerformances->torque_output;
        $data['top_speed'] = $fuelPerformances->top_speed;
        $data['zero_to_hundred'] = $fuelPerformances->zero_to_hundred ?? '0';
        $data['drive_type'] = $fuelPerformances->drive_type ?? '0';
        $suspensions = json_decode($data->suspensions);
        $data['front_suspension'] = $suspensions->front_suspension;
        $data['rear_suspension']   = $suspensions->rear_suspension;
        $data['front_brake_type']  = $suspensions->front_brake_type;
        $data['rear_brake_type']   = $suspensions->rear_brake_type;
        $data['brake_assist']      = $suspensions->brake_assist;
        $data['abs']               = $suspensions->abs;
        $data['ebd']               = $suspensions->ebd;
        $wheelsTyres = json_decode($data->wheels_tyres);
        $data['wheel_type'] = $wheelsTyres->wheel_type ?? '';
        $data['wheel_size'] = $wheelsTyres->wheel_size ?? '';
        $data['tyre_size'] = $wheelsTyres->tyre_size;
        $data['spare_tyre_type'] = $wheelsTyres->spare_tyre_type;
        $steerings = json_decode($data->steerings);
        $data['steering_type'] = $steerings->steering_type;
        $data['power_steering'] = $steerings->power_steering;
        $data['turning_radius'] = $steerings->turning_radius;
        $data['steering_adjustment'] = $steerings->steering_adjustment;
        $dimensions = json_decode($data->dimension_capacities);
        $data['length'] = $dimensions->length;
        $data['width'] = $dimensions->width;
        $data['height'] = $dimensions->height;
        $data['wheelbase'] = $dimensions->wheelbase;
        $data['ground_clearance'] = $dimensions->ground_clearance;
        $data['kerb_weight'] = $dimensions->kerb_weight;
        $data['boot_space'] = $dimensions->boot_space;
        $comfortAccessibilities = json_decode($data->comfort_accessibilities) ?: '[]';
        $data['ac_type'] = $comfortAccessibilities->ac_type;
        $data['rear_ac_vents'] = $comfortAccessibilities->rear_ac_vents;
        $data['power_windows'] = $comfortAccessibilities->power_windows;
        $data['keyless_entry'] = $comfortAccessibilities->keyless_entry;
        $data['push_start'] = $comfortAccessibilities->push_start;
        $data['cruise_control'] = $comfortAccessibilities->cruise_control;
        $data['armrest'] = $comfortAccessibilities->armrest;
        $data['wireless_phone_charging'] = $comfortAccessibilities->wireless_phone_charging;
        $interiors = json_decode($data->interiors);
        $data['seat_material'] = $interiors->seat_material;
        $data['ambient_lighting'] = $interiors->ambient_lighting;
        $data['interior_theme'] = $interiors->interior_theme;
        $data['ventilated_seats'] = $interiors->ventilated_seats;
        $data['heated_seats'] = $interiors->heated_seats;
        $exteriorFeatures = json_decode($data->exterior_features);
        $data['led_headlamps'] = $exteriorFeatures->led_headlamps;
        $data['sunroof_moonroof'] = $exteriorFeatures->sunroof_moonroof;
        $data['rear_defogger'] = $exteriorFeatures->rear_defogger;
        $data['antenna_type'] = $exteriorFeatures->antenna_type;
        $data['orvm_type'] = $exteriorFeatures->orvm_type;
        $safetyFeatures = json_decode($data->safety_features);
        $data['airbags_count'] = $safetyFeatures->airbags_count;
        $data['anti_lock_braking_system'] = $safetyFeatures->anti_lock_braking_system;
        $data['electronic_distribution'] = $safetyFeatures->electronic_distribution;
        $data['electronic_stability_control'] = $safetyFeatures->electronic_stability_control;
        $data['traction_control'] = $safetyFeatures->traction_control;
        $data['hill_assist'] = $safetyFeatures->hill_assist;
        $data['isofix'] = $safetyFeatures->isofix;
        $data['rear_parking_camera'] = $safetyFeatures->rear_parking_camera;
        $data['three_sixty_camera'] = $safetyFeatures->three_sixty_camera;
        $data['tpms'] = $safetyFeatures->tpms;
        $data['adas_features'] = $safetyFeatures->adas_features;
        $warrantyServices = json_decode($data->warranty_services);
        $data['vehicle_warranty'] = $warrantyServices->vehicle_warranty;
        $data['battery_warranty'] = $warrantyServices->battery_warranty;
        $data['motor_warranty'] = $warrantyServices->motor_warranty;
        $data['service_interval'] = $warrantyServices->service_interval;
        $data['roadside_assistance'] = $warrantyServices->roadside_assistance;
        $lightingServices = json_decode($data->lighting_visibilities);
        $data['automatic_headlamps'] = $lightingServices->automatic_headlamps;
        $data['cornering_lamps'] = $lightingServices->cornering_lamps;
        $data['follow_me_home_lamps'] = $lightingServices->follow_me_home_lamps;
        $data['rain_sensing_wipers'] = $lightingServices->rain_sensing_wipers;
        $instrumentClusters = json_decode($data->instrument_clusters);
        $data['digital_instrument_cluster'] = $instrumentClusters->digital_instrument_cluster;
        $data['range_indicator'] = $instrumentClusters->range_indicator;
        $data['battery_percentage'] = $instrumentClusters->battery_percentage;
        $data['speedometer'] = $instrumentClusters->speedometer;
        $data['driving_modes_display'] = $instrumentClusters->driving_modes_display;
        $infotainmentConductivities = json_decode($data->infotainment_conductivities);
        $data['bluetooth'] = $infotainmentConductivities->bluetooth;
        $data['usb_ports'] = $infotainmentConductivities->usb_ports;
        $data['navigation'] = $infotainmentConductivities->navigation;
        $data['android_auto'] = $infotainmentConductivities->android_auto;
        $data['apple_carplay'] = $infotainmentConductivities->apple_carplay;
        $data['audio_system'] = $infotainmentConductivities->audio_system;
        $data['connected_car_tech'] = $infotainmentConductivities->connected_car_tech;
        $data['adaptive_high_beam_assist'] = $infotainmentConductivities->adaptive_high_beam_assist;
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
            'electric_type' => 'required',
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
            $car->car_type = 'Ev';
            $car->market_status = $request->market_status;
            $car->ex_showroom_price = $request->ex_showroom_price;
            $car->regular_price = $request->regular_price;
            $car->offer_price = $request->offer_price;
            $car->offer_end_date = $request->offer_end_date;
            $car->brand_id = $request->brand_id;
            $car->body_type = $request->body_type;
            $car->motor_type = $request->motor_type;
            $car->model_year = $request->model_year;
            $car->fuel_performances = json_encode(EvCarService::motorPerformance($request));
            $car->battery_chargers = json_encode(EvCarService::batteryCharger($request));
            $car->engines = json_encode(EvCarService::rangeEfficiency($request));
            $car->transmissions = json_encode(EvCarService::transmission($request));
            $car->dimension_capacities = json_encode(EvCarService::dimensionCapacity($request));
            $car->suspensions = json_encode(EvCarService::suspension($request));
            $car->wheels_tyres = json_encode(EvCarService::wheelsTyres($request));
            $car->steerings = json_encode(EvCarService::steering($request));
            $car->exterior_features = json_encode(EvCarService::exteriorFeature($request));
            $car->interiors = json_encode(EvCarService::interior($request));
            $car->infotainment_conductivities = json_encode(EvCarService::infotainmentConnectivity($request));
            $car->comfort_accessibilities = json_encode(EvCarService::comfortAccessibility($request));
            $car->safety_features = json_encode(EvCarService::safetyFeature($request));
            $car->instrument_clusters = json_encode(EvCarService::instrumentCluster($request));
            $car->lighting_visibilities = json_encode(EvCarService::lightingVisibility($request));
            $car->warranty_services = json_encode(EvCarService::warrantyService($request));
            $car->faqs = json_encode(EvCarService::makeFaq($request));
            $car->fuel_types = json_encode($request->fuel_types);
            $car->car_ids = json_encode($request->car_ids);
            $car->segment_id = $request->segment_id;
            $car->engine_type = $request->engine_type;
            $car->electric_type = $request->electric_type;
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
            $car->updated_user_id = $this->User->id;
            $car->status = $request->status;
            $car->save();
            DB::commit();
            Toastr::success("Ev Car Updated Successfully", "Success");
            return redirect()->route(request()->segment(1) . '.ev-car.index');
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
            $player =  EvCarService::imagePlayerCreate(decrypt($id));
        }
        $car = Car::find(decrypt($id))->select('car_title', 'id', 'slug')->first();

        $breadcrumbs = [
            ['link' => route(request()->segment(1) . '.dashboard'), 'name' => "Home"],
            ['link' => route(request()->segment(1) . '.car.index'), 'name' => "Car"],
            ['name' => 'Image Player'],
        ];

        return view('backend.common.cars.image_player', compact('breadcrumbs', 'car'))->with('data', $player);
    }

    public function imagePlayerStore(Request $request, $id)
    {
        $this->validate($request, [
            'hight_light_text.*' => 'required',
            'hight_light_photo.*' => 'required',
        ]);
        try {
            $player = ImagePlayer::find($request->id);
            $player->high_light_views = json_encode(EvCarService::gallery($request));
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
