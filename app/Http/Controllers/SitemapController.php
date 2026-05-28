<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use App\Models\ApnokacaPost;
use App\Models\ApnokacaCategory;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [];

        $urls[] = [
            'loc' => url('/'),
            'priority' => '1.0'
        ];

        $staticPages = [
            '/privacy_policy',
            '/author',
            '/Contact'
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => url($page),
                'priority' => '0.8'
            ];
        }

        $categoryPages = [
            '/income-tax',
            '/gst',
            '/finance',
            '/rbi',
            '/budget',
            '/compliance',
            '/notice',
            '/Pan_Aadhaar_News',
        ];

        foreach ($categoryPages as $page) {
            $urls[] = [
                'loc' => url($page),
                'priority' => '0.7'
            ];
        }

        $categories = ApnokacaCategory::all();
        foreach ($categories as $cat) {
            $urls[] = [
                'loc' => url('/showCategory/' . $cat->slug . '/' . encrypt($cat->id)),
                'priority' => '0.6'
            ];
        }

        $posts = ApnokacaPost::where('status', 1)->where('is_deleted', 0)->get();
        foreach ($posts as $post) {
            $urls[] = [
                'loc' => url('/posts/' . $post->slug),
                'priority' => '0.9'
            ];
        }

        $xml = view('sitemap.xml', compact('urls'));

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
