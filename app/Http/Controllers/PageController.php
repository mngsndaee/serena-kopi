<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Menu;

class PageController extends Controller
{
    public function menu()
    {
        $menus = Menu::all()->groupBy('category');
        return view('menu', compact('menus'));
    }

    public function productDetail(?Menu $menu = null): View
    {
        // Kalau dibuka tanpa id (/product-detail), tampilkan minuman pertama.
        $menu ??= Menu::where('category', '!=', Menu::ADD_ON_CATEGORY)->orderBy('id')->first();

        // Add On bukan produk, jadi tidak punya halaman detail.
        abort_if($menu?->category === Menu::ADD_ON_CATEGORY, 404);

        $addOns = Menu::where('category', Menu::ADD_ON_CATEGORY)->orderBy('id')->get();

        $relatedMenus = $menu
            ? Menu::where('category', $menu->category)->whereKeyNot($menu->id)->orderBy('id')->limit(3)->get()
            : collect();

        return view('product-detail', compact('menu', 'addOns', 'relatedMenus'));
    }

    public function about()
    {
        return view('about');
    }
}