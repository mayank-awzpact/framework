<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;


class MyitrNewsController extends Controller
{

    // private function checkBearerToken(Request $request)
    // {
    //     $token = $request->bearerToken();

    //     if ($token !== 'Myitee@123') {
    //         response()->json([
    //             'status' => false,
    //             'message' => 'Unauthorized. Invalid Bearer Token'
    //         ], 401)->send();
    //         exit;
    //     }
    // }
    private function checkBearerToken(Request $request)
{
    $encryptedToken = $request->bearerToken();
//     dd([
//     'encrypted' => $request->bearerToken(),
//     'decrypted' => Crypt::decryptString($request->bearerToken()),
//     'env' => config('app.api_secret_token'),
// ]);


    if (!$encryptedToken) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized. Bearer token missing'
        ], 401)->send();
        exit;
    }

    try {
        // 🔓 Decrypt incoming token
        $decryptedToken = Crypt::decryptString($encryptedToken);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized. Invalid encrypted token'
        ], 401)->send();
        exit;
    }

    // 🔐 Compare with ENV secret
    if ($decryptedToken !== config('app.api_secret_token')) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized. Token mismatch'
        ], 401)->send();
        exit;
    }
}

public function latest(Request $request)
{
      $encryptedToken = $request->host() . ':' . $request->path() . ' - ' . $request->bearerToken();
    $this->checkBearerToken($request);

    $latest = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->orderBy('myitr_news.id', 'desc')
        ->select(
            'myitr_news.id',
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.news_heading',
            'myitr_news.synopsis',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'myitr_news.created_at',
            'news_categories.name as category_name'
        )
        ->first();

    if (!$latest) {
        return response()->json([
            'status' => false,
            'message' => 'No news found'
        ], 404);
    }

    $side = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('myitr_news.id', '!=', $latest->id)
        ->orderBy('myitr_news.id', 'desc')
        ->limit(2)
        ->select(
            'myitr_news.id',
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.synopsis',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'myitr_news.created_at',
            'news_categories.name as category_name'
        )
        ->get();
 $encryptedToken = $request->headers->get('origin');
    return response()->json([
        'status' => true,
        'data' => [
            'latest' => $latest,
            'side'   => $side,
            'token_info' => $encryptedToken
        ]
    ], 200);
}




public function news_right_side(Request $request)
{
    $this->checkBearerToken($request);

    $excludeIds = DB::table('myitr_news')
        ->where('status', 1)
        ->whereNotNull('published_at')
        ->orderBy('id', 'desc')
        ->limit(3)
        ->pluck('id')
        ->toArray();

    $news = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->whereNotIn('myitr_news.id', $excludeIds)
        ->orderBy('myitr_news.id', 'desc')
        ->limit(18)
        ->select(
            'myitr_news.id',
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.synopsis',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'myitr_news.created_at',
            'news_categories.name as category_name'
        )
        ->get();

    return response()->json([
        'status' => true,
        'news' => $news
    ], 200);
}



    // public function show(Request $request, $slug)
    // {
    //     $this->checkBearerToken($request);

    //     $news = DB::table('myitr_news')
    //         ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
    //         ->where('myitr_news.slug', $slug)
    //         ->where('myitr_news.status', 1)
    //         ->select(
    //             'myitr_news.id',
    //             'myitr_news.news_title',
    //             'myitr_news.slug',
    //             'myitr_news.news_heading',
    //             'myitr_news.synopsis',
    //             'myitr_news.content',
    //             'myitr_news.intro_image',
    //             'myitr_news.published_at',
    //             'news_categories.name as category_name'
    //         )
    //         ->first();

    //     if (!$news) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'News not found'
    //         ], 404);
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'news' => $news
    //     ], 200);
    // }
    public function show(Request $request, $slug)
        {
            $this->checkBearerToken($request);

            $lang = $request->query('lang', 'en');
            $news = DB::table('myitr_news')
                ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
                ->where('myitr_news.slug', $slug)
                ->where('myitr_news.status', 1)
                ->select(
                    'myitr_news.*',
                    'news_categories.name as category_name'
                )
                ->first();

            if (!$news) {
                return response()->json([
                    'status' => false,
                    'message' => 'News not found'
                ], 404);
            }

            if ($lang === 'hn') {
                $news->news_title     = $this->translateText($news->news_title, 'hi');
                $news->news_heading  = $this->translateText($news->news_heading, 'hi');
                $news->synopsis      = $this->translateText($news->synopsis, 'hi');
                $news->content       = $this->translateHtmlContent($news->content, 'hi');
                $news->category_name = $this->translateText($news->category_name, 'hi');
                $news->created_by_alias = $this->translateText($news->created_by_alias, 'hi');
            }

            $related = DB::table('myitr_news')
                ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
                ->where('myitr_news.category', $news->category)
                ->where('myitr_news.id', '!=', $news->id)
                ->where('myitr_news.status', 1)
                ->orderBy('myitr_news.published_at', 'desc')
                ->limit(4)
                ->select(
                    'myitr_news.id',
                    'myitr_news.news_title',
                    'myitr_news.slug',
                    // 'myitr_news.intro_image',
                    'news_categories.name as category_name'
                )
                ->get();

            if ($lang === 'hn') {
                foreach ($related as $r) {
                    $r->news_title    = $this->translateText($r->news_title, 'hi');
                    $r->category_name = $this->translateText($r->category_name, 'hi');
                }
            }

            $excludeIds = DB::table('myitr_news')
                ->where('status', 1)
                ->whereNotNull('published_at')
                ->orderBy('id', 'desc')
                ->limit(3)
                ->pluck('id')
                ->toArray();

            $rightSideNews = DB::table('myitr_news')
                ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
                ->where('myitr_news.status', 1)
                ->whereNotNull('myitr_news.published_at')
                ->whereNotIn('myitr_news.id', $excludeIds)
                ->orderBy('myitr_news.id', 'desc')
                ->limit(5)
                ->select(
                    'myitr_news.news_title',
                    'myitr_news.slug',
                    'myitr_news.synopsis',
                    'myitr_news.published_at',
                    'news_categories.name as category_name'
                )
                ->get();

            if ($lang === 'hn') {
                foreach ($rightSideNews as $rs) {
                    $rs->news_title    = $this->translateText($rs->news_title, 'hi');
                    $rs->synopsis      = $this->translateText($rs->synopsis, 'hi');
                    $rs->category_name = $this->translateText($rs->category_name, 'hi');
                }
            }

            return response()->json([
                'status' => true,
                'lang' => $lang,
                'news' => $news,
                'related_news' => $related,
                'right_side_news' => $rightSideNews
            ], 200);
        }

        private function translateText($text, $targetLang = 'hi')
            {
                if (empty($text)) return $text;

                $response = Http::get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => 'en',
                    'tl' => $targetLang,
                    'dt' => 't',
                    'q' => $text
                ]);

                if (!$response->ok()) return $text;

                return collect($response->json()[0])->pluck(0)->implode(' ');
            }

        private function translateHtmlContent($html, $targetLang = 'hi')
        {
            if (empty($html)) return $html;

            libxml_use_internal_errors(true);

            $dom = new \DOMDocument('1.0', 'UTF-8');

            $dom->loadHTML('<?xml encoding="utf-8" ?><div id="wrap">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            $xpath = new \DOMXPath($dom);

            foreach ($xpath->query('//text()') as $textNode) {

                $text = trim($textNode->nodeValue);

                if ($text === '' || preg_match('/[#{};:=<>]/', $text)) {
                    continue;
                }

                $translated = $this->translateText($text, $targetLang);

                if (!empty($translated)) {
                    $textNode->nodeValue = $translated;
                }
            }

            $wrapper = $dom->getElementById('wrap');

            if (!$wrapper) {
                return $html;
            }

            $result = '';
            foreach ($wrapper->childNodes as $child) {
                $result .= $dom->saveHTML($child);
            }

            return $result;
        }

    public function search(Request $request)
    {
        $this->checkBearerToken($request);

        $query = trim($request->input('query'));

        if (!$query || strlen($query) < 3) {
            return response()->json([
                'status' => false,
                'message' => 'Search query must be at least 3 characters.',
                'results' => []
            ], 422);
        }

        $results = DB::table('myitr_news')
            ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
            ->where('myitr_news.status', 1)
            ->whereNotNull('myitr_news.published_at')
            ->where(function ($q) use ($query) {
                $q->where('myitr_news.news_title', 'LIKE', "%{$query}%")
                  ->orWhere('myitr_news.synopsis', 'LIKE', "%{$query}%")
                  ->orWhere('myitr_news.news_heading', 'LIKE', "%{$query}%");
            })
            ->orderBy('myitr_news.published_at', 'desc')
            ->limit(10)
            ->select(
                'myitr_news.id',
                'myitr_news.news_title',
                'myitr_news.slug',
                'news_categories.name as category_name',
                'myitr_news.published_at',
                'myitr_news.intro_image'
            )
            ->get();

        return response()->json([
            'status' => true,
            'results' => $results->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->news_title,
                    'slug' => $item->slug,
                    'category' => $item->category_name ?? 'General',
                    'published_at' => $item->published_at,
                    'intro_image' => $item->intro_image,
                    'url' => url('/news/' . $item->slug),
                ];
            })
        ], 200);
    }
    public function categories(Request $request)
    {
        $this->checkBearerToken($request);

        $categories = DB::table('news_categories')
            ->where('status', 'active')
            ->orderBy('name')
            ->select('id', 'name')
            ->get();

        return response()->json(['status' => true, 'categories' => $categories]);
    }


    public function featuredIncomeTax(Request $request)
    {
        $this->checkBearerToken($request);

        $news = DB::table('myitr_news')
            ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
            ->where('news_categories.name', 'Income Tax')
            ->where('myitr_news.status', 1)
            ->orderBy('myitr_news.published_at', 'desc')
            ->limit(10)
            ->select(
                'myitr_news.id',
                'myitr_news.news_title',
                'myitr_news.slug',
                'myitr_news.intro_image',
                'myitr_news.published_at',
                'news_categories.name as category_name'
            )
            ->get();

        return response()->json(['status' => true, 'featured' => $news]);
    }
    public function group_new(Request $request)
{
    $this->checkBearerToken($request);

    $gst = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('news_categories.name', 'GST')
        ->orderBy('myitr_news.published_at', 'desc')
        ->limit(6)
        ->select(
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.news_heading',
            'myitr_news.published_at',
            'news_categories.name as category_name',
            'myitr_news.created_by_alias'
        )
        ->get();

    $budget = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('news_categories.name', 'Budget')
        ->orderBy('myitr_news.published_at', 'desc')
        ->limit(4)
        ->select(
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.news_heading',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'news_categories.name as category_name',
            'myitr_news.created_by_alias'
        )
        ->get();

    $finance = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('news_categories.name', 'Finance')
        ->orderBy('myitr_news.published_at', 'desc')
        ->limit(4)
        ->select(
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.news_heading',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'news_categories.name as category_name',
            'myitr_news.created_by_alias'
        )
        ->get();

    return response()->json([
        'status' => true,
        'data' => [
            'gst'     => $gst,
            'budget' => $budget,
            'finance'=> $finance
        ]
    ]);
}



public function global_rbi_news(Request $request)
{
    $this->checkBearerToken($request);

    $globalNews = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('news_categories.name', 'Global News')
        ->orderBy('myitr_news.published_at', 'desc')
        ->limit(5)
        ->select(
            'myitr_news.id',
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'myitr_news.news_heading',
            'news_categories.name as category_name'
        )
        ->get();

    $rbiNews = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('news_categories.name', 'RBI')
        ->orderBy('myitr_news.published_at', 'desc')
        ->limit(4)
        ->select(
            'myitr_news.id',
            'myitr_news.news_title',
            'myitr_news.slug',
            'myitr_news.intro_image',
            'myitr_news.published_at',
            'myitr_news.news_heading',
            'news_categories.name as category_name'
        )
        ->get();

    return response()->json([
        'status' => true,
        'data' => [
            'global_news' => $globalNews,
            'rbi' => $rbiNews
        ]
    ]);
}



public function categoryByType(Request $request)
{
    $this->checkBearerToken($request);

    $categoryId = $request->query('category_id');
    $type = $request->query('type');

    if (!$categoryId || !$type) {
        return response()->json([
            'status' => false,
            'message' => 'category_id and type are required'
        ], 422);
    }

    if ($type === 'circular') {

        $circulars = DB::table('circulars as c')
            ->leftJoin('news_categories as nc', 'nc.id', '=', 'c.category')
            ->where('c.status', 1)
            ->where('c.category', $categoryId)
            ->orderBy('c.circular_date', 'desc')
            ->select(
                'c.id',
                'c.circular_title as title',
                'c.circular_heading',
                'c.description',
                'c.tags',
                DB::raw("CONCAT('" . asset('storage/') . "/', c.pdf_file) as pdf_file"),
                'c.circular_date as published_at',
                'nc.name as category_name'
            )
            ->get();

        return response()->json([
            'status' => true,
            'type' => 'circular',
            'category_id' => $categoryId,
            'data' => $circulars
        ]);
    }

    $news = DB::table('myitr_news')
        ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
        ->where('myitr_news.status', 1)
        ->whereNotNull('myitr_news.published_at')
        ->where('myitr_news.category', $categoryId)
        ->where('myitr_news.type', $type)
        ->orderBy('myitr_news.published_at', 'desc')
        ->select(
            'myitr_news.id',
            'myitr_news.news_title as title',
            'myitr_news.slug',
            'myitr_news.synopsis',
            'myitr_news.intro_image',
            'myitr_news.type',
            'myitr_news.published_at',
            'news_categories.name as category_name'
        )
        ->get();

    return response()->json([
        'status' => true,
        'type' => $type,
        'category_id' => $categoryId,
        'data' => $news
    ]);
}
// public function categoryByType(Request $request)
// {
//     $this->checkBearerToken($request);

//     $categoryId = $request->query('category_id');
//     $type = $request->query('type');

//     if (!$categoryId || !$type) {
//         return response()->json([
//             'status' => false,
//             'message' => 'category_id and type are required'
//         ], 422);
//     }

//     $news = DB::table('myitr_news')
//         ->leftJoin('news_categories', 'news_categories.id', '=', 'myitr_news.category')
//         ->where('myitr_news.status', 1)
//         ->whereNotNull('myitr_news.published_at')
//         ->where('myitr_news.category', $categoryId)
//         ->where('myitr_news.type', $type)
//         ->orderBy('myitr_news.published_at', 'desc')
//         ->select(
//             'myitr_news.id',
//             'myitr_news.news_title',
//             'myitr_news.slug',
//             'myitr_news.synopsis',
//             'myitr_news.intro_image',
//             'myitr_news.type',
//             'myitr_news.published_at',
//             'news_categories.name as category_name'
//         )
//         ->get();

//     return response()->json([
//         'status' => true,
//         'category_id' => $categoryId,
//         'type' => $type,
//         'data' => $news
//     ]);
// }
}