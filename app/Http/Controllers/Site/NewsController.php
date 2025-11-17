<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $menus = Menu::getTree();
        $news = News::published()
                   ->with('previewImage')
                   ->latest('published_at')
                   ->paginate(12);

        return view('site.news.index', compact('menus', 'news'));
    }

    public function show($slug)
    {
        $newsItem = News::where('slug', $slug)
                       ->published()
                       ->with(['images' => function($query) {
                           $query->orderBy('order');
                       }])
                       ->firstOrFail();

        $menus = Menu::getTree();

        $relatedNews = News::published()
                          ->where('id', '!=', $newsItem->id)
                          ->with('previewImage')
                          ->latest('published_at')
                          ->take(4)
                          ->get();

        return view('site.news.show', compact('newsItem', 'menus', 'relatedNews'));
    }
}
