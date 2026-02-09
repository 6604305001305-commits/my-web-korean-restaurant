<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'ตะกร้าสินค้าว่างเปล่า');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $tax = $subtotal * 0.07; // VAT 7%
        $deliveryFee = 0; // Will be calculated based on order type
        $total = $subtotal + $tax;

        // --- ส่วนที่แก้ไข: ดึงข้อมูลโต๊ะทั้งหมดส่งไปที่ View ---
        $tables = Table::all(); 

        return view('orders.checkout', compact('cart', 'subtotal', 'tax', 'deliveryFee', 'total', 'tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:online,dine_in',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required_if:order_type,online',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,promptpay',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'ตะกร้าสินค้าว่างเปล่า');
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $tax = $subtotal * 0.07;
            $deliveryFee = $request->order_type === 'online' ? 50 : 0;
            $total = $subtotal + $tax + $deliveryFee;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'table_id' => session()->get('table_id'),
                'order_type' => $request->order_type,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'special_instructions' => $item['special_instructions'] ?? null,
                ]);
            }

            // Create payment
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending', // Default to pending for all methods initially
                'amount' => $total,
            ]);

            DB::commit();

            // Clear cart
            session()->forget('cart');

            return redirect()->route('orders.confirmation', $order->id)
                ->with('success', 'สั่งอาหารสำเร็จ! กำลังนำคุณไปยังหน้ายืนยัน');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    public function confirmation($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'payment'])
            ->findOrFail($orderId);

        // Check if user owns this order or is guest
        if (Auth::check() && $order->user_id != Auth::id()) {
            abort(403);
        }

        return view('orders.confirmation', compact('order'));
    }

    public function myOrders()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems.menuItem', 'payment', 'table'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    public function show($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'payment', 'table'])
            ->findOrFail($orderId);

        // Check if user owns this order
        if (Auth::check() && $order->user_id != Auth::id()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }
}