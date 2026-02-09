<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    // 1. หน้าข้อมูลส่วนตัว
    public function index()
    {
        return view('profile.index', ['user' => Auth::user()]);
    }

    // 2. บันทึกข้อมูลส่วนตัว
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'birthdate' => 'nullable|date',
        ]);

        $user = Auth::user();
        /** @var \App\Models\User $user */
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'birthdate' => $request->birthdate,
        ]);

        return back()->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }

    // 3. หน้าที่อยู่จัดส่ง
    public function address()
    {
        return view('profile.address', ['user' => Auth::user()]);
    }

    // 4. บันทึกที่อยู่
    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        /** @var \App\Models\User $user */
        $user->update([
            'address' => $request->address,
        ]);

        return back()->with('success', 'บันทึกที่อยู่เรียบร้อยแล้ว');
    }
}
