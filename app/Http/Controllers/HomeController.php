<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        $popularItems = MenuItem::where('is_popular', true)
            ->where('is_available', true)
            ->with('category')
            ->take(8)
            ->get();
        
        return view('home', compact('categories', 'popularItems'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}