<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::getTree();
        $latestNews = News::published()
                         ->with('previewImage')
                         ->latest('published_at')
                         ->take(6)
                         ->get();

        return view('site.home', compact('menus', 'latestNews'));
    }
}
