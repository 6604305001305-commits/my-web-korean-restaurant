<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('table_number')->paginate(20);

        return view('admin.tables.index', compact('tables'));
    }

    // public function updateStatus(Request $request, $id)
    // {
    //     $request->validate([
    //         'status' => 'required|in:available,occupied,reserved'
    //     ]);

    //     $table = Table::findOrFail($id);
    //     $table->update(['status' => $request->status]);

    //     return redirect()->back()
    //         ->with('success', 'อัพเดทสถานะโต๊ะสำเร็จ!');
    // }
    public function updateStatus(Request $request, $id)
    {
        try {
            // 1. หาโต๊ะตาม ID
            $table = Table::findOrFail($id);

            // 2. รับค่าสถานะที่ส่งมา (available, occupied, reserved)
            $status = $request->input('status');

            // 3. บันทึก
            $table->status = $status;
            $table->save();

            // 4. ส่งค่ากลับไปบอกหน้าบ้านว่าสำเร็จ
            return response()->json([
                'success' => true,
                'message' => 'อัปเดตสถานะเรียบร้อยแล้ว'
            ]);
        } catch (\Exception $e) {
            // กรณี Error
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
