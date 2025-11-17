<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class MenuController extends Controller
{
    public function show($slug)
    {
        $menu = Menu::where('slug', $slug)->firstOrFail();
        $menus = Menu::getTree();

        if ($menu->url) {
            return redirect($menu->url);
        }

        return view('site.menu', compact('menu', 'menus'));
    }
}
