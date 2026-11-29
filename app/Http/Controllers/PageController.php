<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class PageController extends Controller
{
    public function menu()
    {
        $menus = Menu::all()->groupBy('category');
        return view('menu', compact('menus'));
    }

    public function about()
    {
        return view('about');
    }
}
