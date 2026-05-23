<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Models\Service;
use Illuminate\Http\Request;


class SitemapController extends Controller
{
    public function index()
    {
        $stacicPages = [
          
            ['loc' => url('service.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('static.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],

        ];

        return response()->view('sitemap.index', [
            'items' => $stacicPages,
        ])->header('Content-Type', 'text/xml');
    }



    public function service()
    {
        $services = Service::whereStatus(1)->whereLanguage('en')
            ->select('id','language','service_name', 'slug', 'photo', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get()
           
            ->map(function ($service) {
                return [
                    'loc'      => url('service/' . $service->slug),
                    'lastmod'  => $service->created_at->toAtomString(),
                    'freq'     => 'daily',
                    'priority' => '0.9',
                    'images'   => $service->photo
                        ? [['url' => $service->photo, 'title' => $service->service_name]]
                        : [],
                ];
            })
            ->values();

        return response()->view('sitemap.show', [
            'items' => $services,
        ])->header('Content-Type', 'text/xml');
    }

    public function staticPage()
    {
        $staticPages = [
            ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'freq' => 'yearly', 'priority' => '1.0'],
           ['loc' => url('page/contact-us'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/about-us'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/privacy-policy'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/terms-and-condition'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
           

        ];

        return response()->view('sitemap.show', [
            'items' => $staticPages,
        ])->header('Content-Type', 'text/xml');
    }

    public static function filter($string)
    {
        $string = (string) $string;
        return preg_replace('/[\s%\-]+/', '', $string);
    }

   


}
