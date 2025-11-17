<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('parent', 'children')
                    ->orderBy('parent_id')
                    ->orderBy('order')
                    ->get();

        $menuTree = Menu::getTree();

        return view('admin.menus.index', compact('menus', 'menuTree'));
    }

    public function create()
    {
        $parentMenus = Menu::whereNull('parent_id')->orderBy('order')->get();
        return view('admin.menus.create', compact('parentMenus'));
    }

    public function store(MenuRequest $request)
    {
        $menu = Menu::create($request->validated());

        return redirect()->route('admin.menus.index')
                        ->with('success', 'Menu created successfully.');
    }

    public function show(Menu $menu)
    {
        $menu->load('parent', 'children');
        return view('admin.menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $parentMenus = Menu::whereNull('parent_id')
                          ->where('id', '!=', $menu->id)
                          ->orderBy('order')
                          ->get();

        return view('admin.menus.edit', compact('menu', 'parentMenus'));
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        $menu->update($request->validated());

        return redirect()->route('admin.menus.index')
                        ->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->children()->count() > 0) {
            return redirect()->route('admin.menus.index')
                           ->with('error', 'Cannot delete menu with child items. Delete child items first.');
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')
                        ->with('success', 'Menu deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menus,id',
            'items.*.order' => 'required|integer|min:0',
        ]);

        foreach ($request->items as $item) {
            Menu::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
