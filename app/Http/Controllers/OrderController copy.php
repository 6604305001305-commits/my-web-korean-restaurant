<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Table; // *** เรียกใช้ Model Table ***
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

        return view('profile.orders', compact('orders'));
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

        $tax = $subtotal * 0.07;
        $deliveryFee = 0;
        $total = $subtotal + $tax;

        // *** ดึงข้อมูลโต๊ะจาก Database เรียงตามชื่อโต๊ะ ***
        $tables = Table::orderBy('table_number', 'asc')->get();

        return view('orders.checkout', compact('cart', 'subtotal', 'tax', 'deliveryFee', 'total', 'tables'));
    }

    public function store(Request $request)
    {
        // 1. Validate
        $request->validate([
            'order_type' => 'required|in:online,dine_in',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            // ถ้าเลือก Online ต้องกรอกที่อยู่
            'delivery_address' => 'required_if:order_type,online',
            // ถ้าเลือก Dine-in ต้องเลือกโต๊ะ (ส่ง table_id มา)
            'table_id' => 'required_if:order_type,dine_in',

            'payment_method' => 'required|in:cash,bank_transfer,credit_card,promptpay,pay_later',
            'slip_image_bank' => 'required_if:payment_method,bank_transfer|image|max:4096',
            'slip_image_promptpay' => 'required_if:payment_method,promptpay|image|max:4096',
        ], [
            'delivery_address.required_if' => 'กรุณากรอกที่อยู่สำหรับจัดส่ง',
            'table_id.required_if' => 'กรุณาเลือกโต๊ะที่นั่ง',
            'slip_image_bank.required_if' => 'กรุณาแนบสลิปการโอนเงิน',
            'slip_image_promptpay.required_if' => 'กรุณาแนบสลิปการโอนเงิน',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('menu.index');

        DB::beginTransaction();

        try {
            // คำนวณยอดเงิน
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $tax = $subtotal * 0.07;
            $deliveryFee = ($request->order_type === 'online') ? 50 : 0;
            $total = $subtotal + $tax + $deliveryFee;

            // Save Slip
            $slipPath = null;
            if ($request->hasFile('slip_image_bank')) {
                $slipPath = $request->file('slip_image_bank')->store('payment-slips', 'public');
            } elseif ($request->hasFile('slip_image_promptpay')) {
                $slipPath = $request->file('slip_image_promptpay')->store('payment-slips', 'public');
            }

            // Create Order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'table_id' => $request->table_id, // บันทึก ID โต๊ะ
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

            // Create Items
            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'special_instructions' => $item['special_instructions'] ?? null,
                ]);
            }

            // Create Payment
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'amount' => $total,
                'slip_image' => $slipPath,
            ]);

            // *** อัปเดตสถานะโต๊ะเป็น "ไม่ว่าง" (Occupied) ***
            if ($request->order_type == 'dine_in' && $request->table_id) {
                $table = Table::find($request->table_id);
                if ($table) {
                    $table->update(['status' => 'occupied']);
                }
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.confirmation', $order->id)
                ->with('success', 'สั่งอาหารสำเร็จ!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage())->withInput();
        }
    }

    // method confirmation, show เหมือนเดิม
    public function confirmation($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'payment'])->findOrFail($orderId);
        if (Auth::check() && $order->user_id && $order->user_id != Auth::id()) abort(403);
        return view('orders.confirmation', compact('order'));
    }

    public function show($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'payment'])->findOrFail($orderId);
        if (Auth::check() && $order->user_id && $order->user_id != Auth::id()) abort(403);
        return view('orders.show', compact('order'));
    }
}
