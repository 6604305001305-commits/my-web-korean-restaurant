<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\PromptPayService;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    protected $promptpayService;

    public function __construct(PromptPayService $promptpayService)
    {
        $this->promptpayService = $promptpayService;
    }

    public function show($orderId)
    {
        $order = Order::with('payment')->findOrFail($orderId);

        $promptpayQR = null;

        // ตรวจสอบว่ามีการสร้างข้อมูล Payment หรือยัง และเลือกวิธีชำระเป็น PromptPay หรือไม่
        if ($order->payment && $order->payment->payment_method == 'promptpay') {

            // *** จุดที่มักจะลืม: กำหนดเบอร์ PromptPay ***
            // ดึงจาก Config หรือใส่เบอร์ร้านค้าตรงนี้ได้เลย (เช่น '0812345678')
            $promptPayTarget = config('payment.promptpay_phone', '0812345678');

            $promptpayQR = $this->promptpayService->generateQR(
                $promptPayTarget,
                $order->total
            );
        }

        return view('payments.show', compact('order', 'promptpayQR'));
    }

    public function uploadSlip(Request $request, $orderId)
    {
        $request->validate([
            'slip_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($orderId);
        $payment = $order->payment;

        if (!$payment) {
            return back()->with('error', 'ไม่พบข้อมูลการชำระเงิน');
        }

        // Delete old slip if exists
        if ($payment->slip_image && Storage::disk('public')->exists($payment->slip_image)) {
            Storage::disk('public')->delete($payment->slip_image);
        }

        // Store new slip
        $path = $request->file('slip_image')->store('payment-slips', 'public');

        $payment->update([
            'slip_image' => $path,
            'payment_status' => 'pending',
            'payment_details' => 'รอตรวจสอบสลิป', // หรือจะเก็บเวลาโอนก็ได้
        ]);

        return back()->with('success', 'อัพโหลดสลิปการชำระเงินสำเร็จ! รอการตรวจสอบ');
    }

    public function confirmPayment($orderId)
    {
        $order = Order::findOrFail($orderId);
        $payment = $order->payment;

        if (!$payment) {
            return back()->with('error', 'ไม่พบข้อมูลการชำระเงิน');
        }

        $payment->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        // อัปเดตสถานะ Order ด้วยเมื่อจ่ายเงินแล้ว
        $order->update([
            'status' => 'confirmed',
        ]);

        return redirect()->route('orders.show', $orderId)
            ->with('success', 'ยืนยันการชำระเงินสำเร็จ!');
    }

    public function receipt($orderId)
    {
        $order = Order::with(['orderItems.menuItem', 'payment'])->findOrFail($orderId);

        return view('payments.receipt', compact('order'));
    }
}
