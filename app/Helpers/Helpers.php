<?php

namespace App\Helpers;
use Carbon\Carbon;
use App\Models\Blog;
use App\Models\Size;
use App\Models\User;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Slider;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\BodyType;
use App\Models\Language;
use App\Models\ModelYear;
use App\Models\Locations\Thana;
use App\Models\Locations\District;
use App\Models\Locations\Division;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;




class  Helper
{



    public static function setting()
    {
        return Cache::rememberForever('setting', function () {
            return Setting::firstOrFail();
        });
    }
 public static function Language()
    {
         return Cache::rememberForever('language', function () {
            return Language::pluck('language', 'shortname');
        });
    }
    public static function AuthLanguage()
    {
        return Language::whereIn('shortname', json_decode(Auth::user()->language))->pluck('language', 'shortname');
    }

   
    public static function getCountry($id)
    {

        return Country::find($id);
    }
    public static function getDivision($id)
    {

        return Division::find($id);
    }

    public static function getDistrict($id)
    {

        return District::find($id);
    }
    public static function getThana($id)
    {

        return Thana::find($id);
    }

    public static function getSlider()
    {

        return Slider::wherestatus(1)->inRandomOrder()->first();
    }
   
   

    public static function allBodyTypes()
    {

        return BodyType::whereStatus(1)->pluck('body_type_name', 'id');
    }
    

 public static function sizePluckValue(){

            return Size::wherestatus(1)->pluck('size','id');

    }
   public static function getcolors(){
     return Color::wherestatus(1)->get(['id','color_name']);

    }
      public static function colorPluckValue(){
     return Color::wherestatus(1)->pluck('color_name','id');

    }
    public static function getColorName($id)
    {
        return Color::find($id)->color_name??'No Color ';
    }


    public static function divisionPluckValue()
    {
        return Division::wherestatus(1)->pluck('division', 'id');
    }

    public static function getDivisions()
    {
        return Division::whereStatus(1)->get(['division', 'id']);
    }

    public static function districtPluckValue()
    {
        return District::whereStatus(1)->pluck('district', 'id');
    }


    public static function bnDate($date = null, string $format = 'd F Y')
    {
        if (! $date) {
            return null;
        }

        $carbon = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);
        $en = ['0','1','2','3','4','5','6','7','8','9'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];

        $months = [
            'January'   => 'জানুয়ারি',
            'February'  => 'ফেব্রুয়ারি',
            'March'     => 'মার্চ',
            'April'     => 'এপ্রিল',
            'May'       => 'মে',
            'June'      => 'জুন',
            'July'      => 'জুলাই',
            'August'    => 'আগস্ট',
            'September' => 'সেপ্টেম্বর',
            'October'   => 'অক্টোবর',
            'November'  => 'নভেম্বর',
            'December'  => 'ডিসেম্বর',
        ];

        $formatted = $carbon->format($format);

        $formatted = str_replace(array_keys($months), array_values($months), $formatted);

        return str_replace($en, $bn, $formatted);
    
}
public static function bnTime($time = null, string $format = 'h:i A')
    {
        if (! $time) {
            return null;
        }

        $carbon = $time instanceof Carbon
            ? $time
            : Carbon::parse($time);
        $en = ['0','1','2','3','4','5','6','7','8','9'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        

        $formatted = $carbon->format($format);

        return str_replace($en, $bn, $formatted);
    }   
public static function bnNumber($number = null)
    {
        if (! $number) {
            return null;
        }

        $en = ['0','1','2','3','4','5','6','7','8','9'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        return str_replace($en, $bn, $number);
    }   
    
   
    public static function countBlog($id)
    {
       $totalBlog = Blog::whereJsonContains('category_ids',[($id)])->count();
       return  self::bnNumber($totalBlog);
    }

   
    public static function countryPluckValue()
    {
        return Cache::rememberForever('countrypluck', function () {
            return Country::pluck('country', 'country');
        });
    }
    public static function Permissions()
    {
        return  Permission::get();
    }

    public static function accessoryImagePath($image)
    {
        return  "https://dev.bikebd.com/storage/app/files/shares/images/motorcycle/thumbs/".$image;
    }
   
   
}
