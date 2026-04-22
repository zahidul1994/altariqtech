<?php

namespace App\Service;

use App\Models\ImagePlayer;
use Illuminate\Support\Facades\Auth;

class EvCarService
{


    public static function motorPerformance($request)
    {
        $data = [
            'motor_type' => $request->motor_type,
            'electric_range' => $request->electric_range,
            'power_output' => $request->power_output,
            'torque_output' => $request->torque_output,
            'top_speed' => $request->top_speed,
            'zero_to_hundred' => $request->zero_to_hundred,
            'drive_type' => $request->drive_type,

        ];

        return $data;
    }





















    public static function rangeEfficiency($request)
    {
        $data = [
            'certified_range' => $request->certified_range,
            'real_world_range' => $request->real_world_range,
            'energy_consumption' => $request->energy_consumption,
            'regenerative_braking' => $request->regenerative_braking,
        ];
        return $data;
    }
    public static function transmission($request)
    {
        $data = [
            'transmission_type' => $request->transmission_type,
            'gearbox' => $request->gearbox,
            'drive_mode_selector' => $request->drive_mode_selector,
        ];
        return $data;
    }



    public static function suspension($request)
    {

        $data = [
            'front_suspension' => $request->front_suspension,
            'rear_suspension' => $request->rear_suspension,
            'front_brake_type' => $request->front_brake_type,
            'rear_brake_type' => $request->rear_brake_type,
            'brake_assist' => $request->brake_assist,
            'abs' => $request->abs,
            'ebd' => $request->ebd,
        ];


        return $data;
    }



    public static function batteryCharger($request)
    {
        $data = [
            'battery_capacity' => $request->battery_capacity,
            'battery_type' => $request->battery_type,
            'number_of_cells' => $request->number_of_cells,
            'name_reference' => $request->name_reference,
            'charging_time_ac' => $request->charging_time_ac,
            'charging_time_dc' => $request->charging_time_dc,
            'charging_port_type' => $request->charging_port_type,
            'onboard_charger_capacity' => $request->onboard_charger_capacity,
            'wireless_charging' => $request->wireless_charging,
        ];

        return $data;
    }

    public static function wheelsTyres($request)
    {
        $data = [
            'wheel_type'   => $request->wheel_type,
            'wheel_size'   => $request->wheel_size,
            'tyre_size'    => $request->tyre_size,
            'spare_tyre_type' => $request->spare_tyre_type,
        ];

        return $data;
    }
    public static function steering($request)
    {
        $data = [
            'steering_type'   => $request->steering_type,
        'power_steering'  => $request->power_steering,
        'turning_radius'  => $request->turning_radius,
        'steering_adjustment' => $request->steering_adjustment,
        ];

        return $data;
    }





    public static function dimensionCapacity($request)
    {
        $data = [

            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'wheelbase' => $request->wheelbase,
            'ground_clearance' => $request->ground_clearance,
            'kerb_weight' => $request->kerb_weight,
            'boot_space' => $request->boot_space,
        ];

        return $data;
    }


    public static function comfortAccessibility($request)
    {
        $data = [
              'ac_type' => $request->ac_type,
            'rear_ac_vents' => $request->rear_ac_vents,
            'power_windows' => $request->power_windows,
            'keyless_entry' => $request->keyless_entry,
            'push_start' => $request->push_start,
            'cruise_control' => $request->cruise_control,
            'armrest' => $request->armrest,
            'wireless_phone_charging' => $request->wireless_phone_charging, 
        ];

        return $data;
    }

    public static function interior($request)
    {
        $data = [
             'seat_material'   => $request->seat_material,
        'ambient_lighting' => $request->ambient_lighting,
        'interior_theme'   => $request->interior_theme,
        'ventilated_seats' => $request->ventilated_seats,
        'heated_seats'     => $request->heated_seats,

        ];

        return $data;
    }
    public static function infotainmentConnectivity($request)
    {
        $data = [
          'touchscreen_size'   => $request->touchscreen_size,
        'audio_system'       => $request->audio_system,
        'apple_carplay'      => $request->apple_carplay,
        'android_auto'       => $request->android_auto,
        'bluetooth'          => $request->bluetooth,
        'usb_ports'          => $request->usb_ports,
        'navigation'         => $request->navigation,
        'adaptive_high_beam_assist' => $request->adaptive_high_beam_assist,
        'connected_car_tech' => $request->connected_car_tech,

        ];

        return $data;
    }


    public static function exteriorFeature($request)
    {
        $data = [
            'led_headlamps'   => $request->led_headlamps,
       'sunroof_moonroof' => $request->sunroof_moonroof,
       'rear_defogger'    => $request->rear_defogger,
       'antenna_type'     => $request->antenna_type,
       'orvm_type'       => $request->orvm_type,
        ];

        return $data;
    }




    public static function safetyFeature($request)
    {
        $data = [
            'airbags_count' => $request->airbags_count,
            'anti_lock_braking_system' => $request->anti_lock_braking_system,
            'electronic_distribution' => $request->electronic_distribution,
            'electronic_stability_control' => $request->electronic_stability_control,
            'traction_control' => $request->traction_control,
            'hill_assist' => $request->hill_assist,
            'isofix' => $request->isofix,
            'rear_parking_camera' => $request->rear_parking_camera,
            'three_sixty_camera' => $request->three_sixty_camera,
            'tpms' => $request->tpms,
            'adas_features' => $request->adas_features, 

        ];

        return $data;
    }

    public static function instrumentCluster($request)
    {
        $data = [
            'digital_instrument_cluster' => $request->digital_instrument_cluster,
            'range_indicator' => $request->range_indicator,
            'battery_percentage' => $request->battery_percentage,
            'speedometer' => $request->speedometer,
            'driving_modes_display' => $request->driving_modes_display,
        ];

        return $data;
    }
    public static function lightingVisibility($request)
    {
        $data = [
             'automatic_headlamps' => $request->automatic_headlamps,
            'cornering_lamps' => $request->cornering_lamps,
            'follow_me_home_lamps' => $request->follow_me_home_lamps,
            'rain_sensing_wipers' => $request->rain_sensing_wipers,
        ];

        return $data;
    }

    public static function entertainmentCommunication($request)
    {
        $data = [
            'integrated_2din_audio' => $request->integrated_2din_audio,
            'wireless_phone_charging' => $request->wireless_phone_charging,
            'bluetooth_connectivity' => $request->bluetooth_connectivity,
            'touchscreen' => $request->touchscreen,
            'touchscreen_size' => $request->touchscreen_size,
            'connectivity' => $request->connectivity,
            'android_auto' => $request->android_auto,
            'apple_carplay' => $request->apple_carplay,
            'no_of_speakers' => $request->no_of_speakers,
            'usb_ports' => $request->usb_ports,
            'additional_features' => $request->additional_features,
            'speakers' => $request->speakers,
            'live_location' => $request->live_location,
            'navigation_live_traffic' => $request->navigation_live_traffic,
            'google_alexa_connectivity' => $request->google_alexa_connectivity,
        ];

        return $data;
    }

    public static function adasFeature($request)
    {
        $data = [
            'forward_collision_warning' => $request->forward_collision_warning,
            'automatic_emergency_braking' => $request->automatic_emergency_braking,
            'traffic_sign_recognition' => $request->traffic_sign_recognition,
            'lane_departure_warning' => $request->lane_departure_warning,
            'lane_keep_assist' => $request->lane_keep_assist,
            'driver_attention_warning' => $request->driver_attention_warning,
            'adaptive_cruise_control' => $request->adaptive_cruise_control,
            'adaptive_high_beam_assist' => $request->adaptive_high_beam_assist,
            'blind_spot_monitor' => $request->blind_spot_monitor
        ];

        return $data;
    }
    public static function warrantyService($request)
    {
        $data = [
            'vehicle_warranty' => $request->vehicle_warranty,
            'battery_warranty' => $request->battery_warranty,
            'motor_warranty' => $request->motor_warranty,
            'service_interval' => $request->service_interval,
            'roadside_assistance' => $request->roadside_assistance,
        ];

        return $data;
    }




    public static function slider($request)
    {
        $colors = array();
        $colorData = $request->color_name;
        for ($i = 0; $i < count($colorData); $i++) {
            $colors[] = array(
                'color_name' => $colorData[$i],
                'color_code' => $request->color_code[$i],
                'color_photo' => $request->color_photo[$i],
            );
        };
        return $colors;
    }


    public static function makeFaq($request)
    {
        $faqs = [];
        foreach ($request['faq'] as $key => $faq) {
            $faqs[] = [
                'faq' => $faq,
                'answer' => $request['answer'][$key] ?? null,
            ];
        }
        return $faqs;
    }



    public static function gallery($request)
    {
        $gallery = array();
        $galleryData = $request->hight_light_text;
        for ($i = 0; $i < count($galleryData); $i++) {
            $gallery[] = array(
                'hight_light_text' => $galleryData[$i],
                'hight_light_photo' => $request->hight_light_photo[$i],
            );
        };
        return $gallery;
    }

    public static function imagePlayerCreate($id)
    {
        $player = new ImagePlayer();
        $player->user_id = Auth::id() ?: 1;
        $player->car_id = $id;
        $player->save();
        return $player;
    }
}
