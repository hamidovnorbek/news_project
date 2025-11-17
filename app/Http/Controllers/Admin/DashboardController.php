<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_news' => News::count(),
            'published_news' => News::published()->count(),
            'total_menus' => Menu::count(),
            'root_menus' => Menu::roots()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
