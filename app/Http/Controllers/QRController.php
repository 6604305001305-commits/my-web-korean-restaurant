<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;

class QRController extends Controller
{
    // สแกน QR Code (สำหรับคนที่มีลิงก์หรือสแกนผ่านกล้อง)
    public function scan($qrCode)
    {
        $table = Table::where('qr_code', $qrCode)
            ->where('is_active', true)
            ->first();

        if (!$table) {
            return redirect()->route('home')
                ->with('error', 'QR Code ไม่ถูกต้องหรือโต๊ะไม่พร้อมใช้งาน');
        }

        // เก็บข้อมูลโต๊ะลง Session
        session([
            'table_id' => $table->id,
            'table_number' => $table->table_number,
            'order_type' => 'dine_in'
        ]);

        return redirect()->route('menu.index')
            ->with('success', 'สแกน QR Code สำเร็จ! คุณกำลังสั่งอาหารที่โต๊ะ ' . $table->table_number);
    }

    // หน้าเลือกโต๊ะ (สำหรับคนที่เดินเข้ามาแล้วไม่มี QR Code หรือเลือกเอง)
    public function dineIn()
    {
        // แก้ไข: ดึงข้อมูลโต๊ะทั้งหมด (ที่เปิดใช้งาน) โดยไม่สนสถานะ ว่าง/ไม่ว่าง
        // เพื่อให้หน้า View แสดงผลได้ครบทุกโต๊ะ และแยกสีตามสถานะ
        $tables = Table::where('is_active', true)
            ->orderBy('table_number', 'asc')
            ->get();

        return view('qr.select-table', compact('tables'));
    }

    // เมื่อกดเลือกโต๊ะจากหน้าเว็บ
    public function selectTable(Request $request)
    {
        $table = Table::findOrFail($request->table_id);

        // ตรวจสอบอีกครั้งเพื่อความชัวร์ว่าโต๊ะว่างจริงๆ (กันคนแย่งกดพร้อมกัน)
        if ($table->status !== 'available') {
            return redirect()->back()
                ->with('error', 'ขออภัย โต๊ะนี้ไม่ว่างหรือถูกจองแล้ว');
        }

        // เก็บข้อมูลลง Session
        session([
            'table_id' => $table->id,
            'table_number' => $table->table_number,
            'order_type' => 'dine_in'
        ]);

        return redirect()->route('menu.index')
            ->with('success', 'เลือกโต๊ะสำเร็จ! คุณกำลังสั่งอาหารที่โต๊ะ ' . $table->table_number);
    }

    // ยกเลิก/ล้างค่าโต๊ะ
    public function clearTable()
    {
        session()->forget(['table_id', 'table_number', 'order_type']);

        return redirect()->route('home')
            ->with('success', 'ยกเลิกการเลือกโต๊ะเรียบร้อย');
    }
}
