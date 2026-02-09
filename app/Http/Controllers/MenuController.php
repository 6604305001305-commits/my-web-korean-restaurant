<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->withCount('activeMenuItems')
            ->orderBy('sort_order')
            ->get();
        
        $query = MenuItem::where('is_available', true)->with('category');
        
        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by dietary preferences
        if ($request->has('vegetarian') && $request->vegetarian == '1') {
            $query->where('is_vegetarian', true);
        }
        
        if ($request->has('spicy') && $request->spicy == '1') {
            $query->where('is_spicy', true);
        }
        
        $menuItems = $query->orderBy('sort_order')->paginate(12);
        
        return view('menu.index', compact('categories', 'menuItems'));
    }

    public function show($slug)
    {
        $menuItem = MenuItem::where('slug', $slug)
            ->where('is_available', true)
            ->with('category')
            ->firstOrFail();
        
        $relatedItems = MenuItem::where('category_id', $menuItem->category_id)
            ->where('id', '!=', $menuItem->id)
            ->where('is_available', true)
            ->take(4)
            ->get();
        
        return view('menu.show', compact('menuItem', 'relatedItems'));
    }
}