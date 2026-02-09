<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // เพิ่มบรรทัดนี้เพื่อใช้สร้าง Slug

class MenuController extends Controller
{
    // 1. หน้าแสดงรายการ
    public function index()
    {
        $categories = Category::with(['menuItems' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])->get();

        return view('admin.menu.index', compact('categories'));
    }

    // 2. หน้าฟอร์มเพิ่มเมนู
    public function create()
    {
        $categories = Category::all();
        return view('admin.menu.create', compact('categories'));
    }

    // 3. บันทึกข้อมูล (แก้ไขใหม่)
    public function store(Request $request)
    {
        // ลบ dd($request->all()); ออกแล้ว เพื่อให้โค้ดทำงานต่อ

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        // สร้าง Slug อัตโนมัติจากชื่อภาษาอังกฤษ (ถ้าไม่มีใช้ชื่อไทย)
        // เช่น "Kimchi Soup" -> "kimchi-soup"
        $data['slug'] = Str::slug($request->name_en ?? $request->name) . '-' . time();

        // จัดการไฟล์รูปภาพ
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menus', 'public');
            $data['image'] = $path;
        }

        // แปลงค่า Checkbox "on" เป็น 1, ถ้าไม่มีเป็น 0
        $data['is_spicy'] = $request->has('is_spicy') ? 1 : 0;
        $data['is_vegetarian'] = $request->has('is_vegetarian') ? 1 : 0;
        $data['is_popular'] = $request->has('is_popular') ? 1 : 0;
        $data['is_available'] = $request->has('is_available') ? 1 : 0;

        MenuItem::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'เพิ่มเมนูเรียบร้อยแล้ว');
    }

    // 4. หน้าฟอร์มแก้ไข
    public function edit($id)
    {
        $menu = MenuItem::findOrFail($id);
        $categories = Category::all();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    // 5. อัปเดตข้อมูล
    public function update(Request $request, $id)
    {
        $menu = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
        ]);

        $data = $request->all();

        // อัปเดต Slug ด้วยถ้าชื่อเปลี่ยน
        if ($request->name_en != $menu->name_en) {
            $data['slug'] = Str::slug($request->name_en ?? $request->name) . '-' . time();
        }

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $data['is_spicy'] = $request->has('is_spicy') ? 1 : 0;
        $data['is_vegetarian'] = $request->has('is_vegetarian') ? 1 : 0;
        $data['is_popular'] = $request->has('is_popular') ? 1 : 0;
        $data['is_available'] = $request->has('is_available') ? 1 : 0;

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'อัปเดตเมนูเรียบร้อยแล้ว');
    }

    // 6. ลบเมนู
    public function destroy($id)
    {
        $menu = MenuItem::findOrFail($id);
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();

        return response()->json(['success' => true]);
    }
}

// <?php

// namespace App\Http\Controllers\Admin;

// use App\Http\Controllers\Controller;
// use App\Models\MenuItem;
// use App\Models\Category;
// use Illuminate\Http\Request;
// use Illuminate\Support\Str; // บรรทัดนี้ Import มาถูกแล้วครับ

// class MenuController extends Controller
// {
//     public function index()
//     {
//         $menuItems = MenuItem::with('category')
//             ->orderBy('sort_order')
//             ->paginate(20);

//         return view('admin.menu.index', compact('menuItems'));
//     }

//     public function create()
//     {
//         // แก้ไข: ใช้ Category:: แทน \App\Models\Category:: (เพราะ use มาแล้วด้านบน)
//         $categories = Category::where('is_active', true)->get();
//         return view('admin.menu.create', compact('categories'));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'category_id' => 'required|exists:categories,id',
//             'name' => 'required|string|max:255',
//             'name_en' => 'nullable|string|max:255',
//             'description' => 'nullable|string',
//             'price' => 'required|numeric|min:0',
//             'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
//         ]);

//         $data = $request->all();

//         // แก้ไข: ลบเครื่องหมาย \ ออก ใช้ Str::slug(...) ได้เลย
//         $data['slug'] = Str::slug($request->name);

//         if ($request->hasFile('image')) {
//             $path = $request->file('image')->store('menu-items', 'public');
//             $data['image'] = $path;
//         }

//         MenuItem::create($data);

//         return redirect()->route('admin.menu.index')
//             ->with('success', 'เพิ่มเมนูสำเร็จ!');
//     }
// }
