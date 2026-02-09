<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <--- 1. เพิ่มบรรทัดนี้เข้ามาครับ

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 2. เปลี่ยนจาก auth()->check() เป็น Auth::check()
        if (!Auth::check()) {
            // ถ้ายังไม่ Login ให้เด้งไปหน้า Login
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
        }

        // เช็กเพิ่มเติมว่าเป็น Admin หรือไม่ (ถ้ามีระบบ Role)
        // if (Auth::user()->role !== 'admin') { ... }

        return $next($request);
    }
}

// <?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\Response;

// class AdminMiddleware
// {
//     public function handle(Request $request, Closure $next): Response
//     {
//         // ตรวจสอบว่า user login และเป็น admin
//         if (!auth()->check()) {
//             return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
//         }

//         // ตรวจสอบว่าเป็น admin (สามารถเพิ่ม role check ได้)
//         // ตอนนี้ให้ user ทุกคนที่ login เข้าถึง admin ได้
//         // ในอนาคตสามารถเพิ่ม: if (auth()->user()->role !== 'admin') { ... }

//         return $next($request);
//     }
// }
