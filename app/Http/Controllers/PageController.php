<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function menu(): View
    {
        $menus = Menu::all()->groupBy('category');

        return view('menu', compact('menus'));
    }

    public function productDetail(Menu $menu): View
    {
        $addOns = Menu::where('category', Menu::ADD_ON_CATEGORY)->get();
        $relatedMenus = Menu::where('id', '!=', $menu->id)
            ->where('category', '!=', Menu::ADD_ON_CATEGORY)
            ->limit(3)
            ->get();

        return view('product-detail', compact('menu', 'addOns', 'relatedMenus'));
    }

    public function about(): View
    {
        return view('about');
    }
}