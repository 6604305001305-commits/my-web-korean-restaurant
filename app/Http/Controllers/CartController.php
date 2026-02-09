<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $menuItem = MenuItem::findOrFail($request->menu_item_id);
        
        if (!$menuItem->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'ขออภัย เมนูนี้ไม่พร้อมให้บริการในขณะนี้'
            ]);
        }
        
        $cart = session()->get('cart', []);
        
        $itemId = $menuItem->id;
        
        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $request->quantity ?? 1;
        } else {
            $cart[$itemId] = [
                'id' => $menuItem->id,
                'name' => $menuItem->name,
                'name_en' => $menuItem->name_en,
                'price' => $menuItem->price,
                'image' => $menuItem->image,
                'quantity' => $request->quantity ?? 1,
                'special_instructions' => $request->special_instructions ?? ''
            ];
        }
        
        session()->put('cart', $cart);
        
        $cartCount = array_sum(array_column($cart, 'quantity'));
        
        return response()->json([
            'success' => true,
            'message' => 'เพิ่มเมนูลงตะกร้าเรียบร้อยแล้ว',
            'cartCount' => $cartCount
        ]);
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $itemId = $request->item_id;
        
        if (isset($cart[$itemId])) {
            if ($request->quantity > 0) {
                $cart[$itemId]['quantity'] = $request->quantity;
            } else {
                unset($cart[$itemId]);
            }
            
            session()->put('cart', $cart);
            
            $subtotal = 0;
            $total = 0;
            
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            return response()->json([
                'success' => true,
                'cartCount' => $cartCount,
                'total' => number_format($total, 2)
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'ไม่พบสินค้าในตะกร้า'
        ]);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $itemId = $request->item_id;
        
        if (isset($cart[$itemId])) {
            unset($cart[$itemId]);
            session()->put('cart', $cart);
            
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            return response()->json([
                'success' => true,
                'message' => 'ลบสินค้าออกจากตะกร้าเรียบร้อยแล้ว',
                'cartCount' => $cartCount,
                'total' => number_format($total, 2)
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'ไม่พบสินค้าในตะกร้า'
        ]);
    }

    public function clear()
    {
        session()->forget('cart');
        
        return response()->json([
            'success' => true,
            'message' => 'ล้างตะกร้าสินค้าเรียบร้อยแล้ว'
        ]);
    }
}