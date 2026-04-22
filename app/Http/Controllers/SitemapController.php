<?php

namespace App\Http\Controllers;


use App\Models\Blog;
use App\Models\News;
use App\Models\Page;
use App\Models\Brand;
use App\Models\Event;
use App\Models\Disease;
use App\Models\Medicine;
use App\Models\Organization;
use App\Models\Service;
use Illuminate\Http\Request;


class SitemapController extends Controller
{
    public function index()
    {
        $stacicPages = [
            ['loc' => url('blog.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('news.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('event.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('vote.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('organization.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('service.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('disease.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('medicine.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('tool.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => url('static.xml'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.8'],

        ];

        return response()->view('sitemap.index', [
            'items' => $stacicPages,
        ])->header('Content-Type', 'text/xml');
    }


    public function organization()
    {
        $organizations= Organization::whereStatus(1)->get(['slug', 'created_at', 'photo', 'organization_name'])->map(function ($organization) {
            return [
                'loc' => url('organization/' . $organization->slug),
                'lastmod' => $organization->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $organization->photo, 'title' => $organization->organization_name]] ?: [],
            ];
        });
        return response()->view('sitemap.show', [
            'items' => $organizations,
        ])->header('Content-Type', 'text/xml');
    }
    public function disease()
    {
        $diseases = Disease::whereStatus(1)->get(['slug', 'created_at', 'photo', 'diseases_name'])->map(function ($disease) {
            return [
                'loc' => url('disease/' . $disease->slug),
                'lastmod' => $disease->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $disease->photo, 'title' => $disease->diseases_name]] ?: [],
            ];
        });

        return response()->view('sitemap.show', [
            'items' => $diseases,
        ])->header('Content-Type', 'text/xml');
    }
    public function event()
    {
        $pages = Event::whereStatus(1)->whereNot('type','Vote')->get(['slug', 'created_at', 'photo', 'title'])->map(function ($page) {
            return [
                'loc' => url('event/' . $page->slug),
                'lastmod' => $page->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $page->photo, 'title' => $page->title]] ?: [],
            ];
        });

        return response()->view('sitemap.show', [
            'items' => $pages,
        ])->header('Content-Type', 'text/xml');
    }
    public function vote()
    {
        $pages = Event::whereStatus(1)->whereType('Vote')->get(['slug', 'created_at', 'photo', 'title'])->map(function ($page) {
            return [
                'loc' => url('vote/' . $page->slug),
                'lastmod' => $page->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $page->photo, 'title' => $page->title]] ?: [],
            ];
        });

        return response()->view('sitemap.show', [
            'items' => $pages,
        ])->header('Content-Type', 'text/xml');
    }
    public function medicine()
    {
        $medicines = Medicine::whereStatus(1)->get(['slug', 'created_at', 'photo', 'medicine_name'])->map(function ($medicine) {
            return [
                'loc' => url('medicine/' . $medicine->slug),
                'lastmod' => $medicine->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $medicine->photo, 'title' => $medicine->medicine_name]] ?: [],
            ];
        });

        return response()->view('sitemap.show', [
            'items' => $medicines,
        ])->header('Content-Type', 'text/xml');
    }

    public function blog()
    {
        $blogs = Blog::whereStatus(1)->get(['title', 'slug', 'photo', 'publish_date'])->map(function ($blog) {
            return [
                'loc' => url('blog/' . $blog->slug),
                'lastmod' => $blog->publish_date,
                'freq' => 'daily',
                'priority' => '0.8',
                'images' =>  [['url' =>$blog->photo, 'title' => $blog->slug]] ?: [],
            ];
        });
        
        return response()->view('sitemap.show', [
            'items' => $blogs,
        ])->header('Content-Type', 'text/xml');
    }
    public function tool()
    {
        $tools = Page::whereStatus(1)->whereType('Tool')->get(['page_name', 'slug', 'photo', 'created_at'])->map(function ($tool) {
            return [
                'loc' => url('tool/' . $tool->slug),
                'lastmod' => $tool->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.8',
                'images' =>  [['url' =>$tool->photo, 'title' => $tool->page_name]] ?: [],
            ];
        });
        
        return response()->view('sitemap.show', [
            'items' => $tools,
        ])->header('Content-Type', 'text/xml');
    }
    public function news()
    {
        $newes = News::whereStatus(1)->get(['title', 'slug', 'photo', 'publish_date'])->map(function ($newes) {
            return [
                'loc' => url('news/' . $newes->slug),
                'lastmod' => $newes->publish_date,
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $newes->photo, 'title' => $newes->title]] ?: [],
            ];
        });
        return response()->view('sitemap.show', [
            'items' => $newes,
        ])->header('Content-Type', 'text/xml');
    }
    public function service()
    {
        $services = Service::whereStatus(1)->get(['service_name', 'slug', 'photo', 'created_at'])->map(function ($services) {
            return [
                'loc' => url('service/' . $services->slug),
                'lastmod' => $services->created_at->toAtomString(),
                'freq' => 'daily',
                'priority' => '0.9',
                'images' =>  [['url' => $services->photo, 'title' => $services->service_name]] ?: [],
            ];
        });
        return response()->view('sitemap.show', [
            'items' => $services,
        ])->header('Content-Type', 'text/xml');
    }

    public function staticPage()
    {
        $staticPages = [
            ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'freq' => 'yearly', 'priority' => '1.0'],
            ['loc' => url('salat-time'), 'lastmod' => now()->toAtomString(), 'freq' => 'yearly', 'priority' => '1.0'],
            ['loc' => url('calendars'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('news'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('blogs'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('organizations'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('brand'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('brand'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/contact-us'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/about-us'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/privacy-policy'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/terms-and-condition'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('page/advertisement-on-sohibd'), 'lastmod' => now()->toAtomString(), 'freq' => 'monthly', 'priority' => '0.6'],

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

    public function feed()
    {
        $newses= News::with('user')->whereStatus(1)->orderBy('publish_date','desc')->take(30)->get(['id','title', 'slug', 'photo', 'created_at','created_user_id','introduction']);
        $blogs= Blog::with('user')->whereStatus(1)->orderBy('publish_date','desc')->take(30)->get(['id','title', 'slug', 'photo', 'created_at','created_user_id','introduction']);
        return response()->view('sitemap.rssfeed',compact('newses','blogs'))->header('Content-Type', 'application/rss+xml');
    }


}
