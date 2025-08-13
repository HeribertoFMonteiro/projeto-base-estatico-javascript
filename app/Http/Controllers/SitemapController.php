<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('/about'), 'priority' => '0.8'],
            ['loc' => url('/contact'), 'priority' => '0.8'],
            ['loc' => url('/privacy'), 'priority' => '0.6'],
            ['loc' => url('/terms'), 'priority' => '0.6'],
            ['loc' => url('/cookies'), 'priority' => '0.6'],
        ];

        $content = view('pages.sitemap', compact('urls'));

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
