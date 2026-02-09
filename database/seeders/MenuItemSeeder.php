<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menuItems = [
            // Bibimbap
            [
                'category_id' => 2,
                'name' => 'บิบิมบับเนื้อ',
                'name_en' => 'Beef Bibimbap',
                'slug' => 'beef-bibimbap',
                'description' => 'ข้าวยำเกาหลีกับเนื้อวัวย่าง ผักสด และไข่ดาว เสิร์ฟพร้อมซอสโคชูจัง',
                'ingredients' => 'ข้าว, เนื้อวัว, ผักโขม, ถั่วงอก, แครอท, เห็ด, ไข่, โคชูจัง',
                'price' => 189.00,
                'is_spicy' => true,
                'is_popular' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 2,
                'name' => 'บิบิมบับผัก',
                'name_en' => 'Vegetable Bibimbap',
                'slug' => 'vegetable-bibimbap',
                'description' => 'ข้าวยำเกาหลีกับผักรวม 7 ชนิด เมนูมังสวิรัติ',
                'ingredients' => 'ข้าว, ผักโขม, ถั่วงอก, แครอท, เห็ด, ซูกินี, ไข่, โคชูจัง',
                'price' => 149.00,
                'is_spicy' => true,
                'is_vegetarian' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => 2,
                'name' => 'ดอลซอทบิบิมบับ',
                'name_en' => 'Dolsot Bibimbap',
                'slug' => 'dolsot-bibimbap',
                'description' => 'บิบิมบับเสิร์ฟในหม้อหินร้อน ข้าวด้านล่างจะกรอบหอม',
                'ingredients' => 'ข้าว, เนื้อวัว, ผักโขม, ถั่วงอก, แครอท, เห็ด, ไข่, โคชูจัง',
                'price' => 219.00,
                'is_spicy' => true,
                'is_popular' => true,
                'sort_order' => 3,
            ],
            
            // Main Dishes
            [
                'category_id' => 1,
                'name' => 'บูลโกกิ',
                'name_en' => 'Bulgogi',
                'slug' => 'bulgogi',
                'description' => 'เนื้อวัวย่างหมักซอสพิเศษ รสชาติหวานนำเค็มตาม',
                'ingredients' => 'เนื้อวัว, ซอสถั่วเหลือง, กระเทียม, หอมใหญ่, น้ำตาล, งา',
                'price' => 249.00,
                'is_popular' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 1,
                'name' => 'ซัมกยอบซัล',
                'name_en' => 'Samgyeopsal',
                'slug' => 'samgyeopsal',
                'description' => 'หมูสามชั้นย่าง เสิร์ฟพร้อมผักสดและซอสจิ้ม',
                'ingredients' => 'หมูสามชั้น, ผักกาดหอม, กระเทียม, พริก, ซอสจิ้ม',
                'price' => 269.00,
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => 1,
                'name' => 'จาพาเจ',
                'name_en' => 'Japchae',
                'slug' => 'japchae',
                'description' => 'เส้นวุ้นเซนผัดกับผักและเนื้อสัตว์ รสชาติกลมกล่อม',
                'ingredients' => 'เส้นวุ้นเซน, เนื้อวัว, ผักโขม, แครอท, เห็ด, หอมใหญ่',
                'price' => 169.00,
                'sort_order' => 3,
            ],
            
            // Soups & Stews
            [
                'category_id' => 3,
                'name' => 'กิมจิชิเก',
                'name_en' => 'Kimchi Jjigae',
                'slug' => 'kimchi-jjigae',
                'description' => 'สตูว์กิมจิรสเผ็ดจัดจ้าน เสิร์ฟร้อนๆ',
                'ingredients' => 'กิมจิ, เต้าหู้, หมูสามชั้น, หอมใหญ่, โคชูจัง',
                'price' => 159.00,
                'is_spicy' => true,
                'is_popular' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 3,
                'name' => 'ซุนดูบูชิเก',
                'name_en' => 'Sundubu Jjigae',
                'slug' => 'sundubu-jjigae',
                'description' => 'สตูว์เต้าหู้นุ่มเผ็ดร้อน เสิร์ฟพร้อมไข่ดิบ',
                'ingredients' => 'เต้าหู้นุ่ม, หอย, กุ้ง, โคชูการุ, ไข่',
                'price' => 179.00,
                'is_spicy' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => 3,
                'name' => 'ซามเกทัง',
                'name_en' => 'Samgyetang',
                'slug' => 'samgyetang',
                'description' => 'ไก่ต้มสมุนไพร บำรุงร่างกาย',
                'ingredients' => 'ไก่, โสม, ข้าวเหนียว, กระเทียม, เกาลัด',
                'price' => 289.00,
                'sort_order' => 3,
            ],
            
            // Fried Dishes
            [
                'category_id' => 4,
                'name' => 'ทักคังจอง',
                'name_en' => 'Dakgangjeong',
                'slug' => 'dakgangjeong',
                'description' => 'ไก่ทอดกรอบราดซอสเผ็ดหวาน โรยงาขาว',
                'ingredients' => 'ไก่, แป้งทอด, โคชูจัง, น้ำตาล, กระเทียม, งา',
                'price' => 189.00,
                'is_spicy' => true,
                'is_popular' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 4,
                'name' => 'ปาจอน',
                'name_en' => 'Pajeon',
                'slug' => 'pajeon',
                'description' => 'แพนเค้กหอมต้นกับทะเล กรอบนอกนุ่มใน',
                'ingredients' => 'ต้นหอม, กุ้ง, หอย, แป้ง, ไข่',
                'price' => 149.00,
                'sort_order' => 2,
            ],
            [
                'category_id' => 4,
                'name' => 'คิมมารี',
                'name_en' => 'Gimmari',
                'slug' => 'gimmari',
                'description' => 'สาหร่ายทอดกรอบ ห่อเส้นวุ้นเซน',
                'ingredients' => 'สาหร่าย, เส้นวุ้นเซน, แป้งทอด',
                'price' => 99.00,
                'sort_order' => 3,
            ],
            
            // Side Dishes
            [
                'category_id' => 5,
                'name' => 'กิมจิ',
                'name_en' => 'Kimchi',
                'slug' => 'kimchi',
                'description' => 'ผักกาดดองเกาหลีรสเผ็ด',
                'ingredients' => 'ผักกาดขาว, โคชูการุ, กระเทียม, ขิง',
                'price' => 49.00,
                'is_spicy' => true,
                'is_vegetarian' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 5,
                'name' => 'แกงจังอาจี',
                'name_en' => 'Kkakdugi',
                'slug' => 'kkakdugi',
                'description' => 'หัวไชเท้าดองเกาหลี',
                'ingredients' => 'หัวไชเท้า, โคชูการุ, กระเทียม',
                'price' => 49.00,
                'is_spicy' => true,
                'is_vegetarian' => true,
                'sort_order' => 2,
            ],
            
            // Beverages
            [
                'category_id' => 6,
                'name' => 'ชาข้าวอบเกาหลี',
                'name_en' => 'Boricha',
                'slug' => 'boricha',
                'description' => 'ชาข้าวบาร์เลย์คั่ว หอมกรุ่น',
                'price' => 39.00,
                'sort_order' => 1,
            ],
            [
                'category_id' => 6,
                'name' => 'น้ำผลไม้ยูสุ',
                'name_en' => 'Yuzu Juice',
                'slug' => 'yuzu-juice',
                'description' => 'น้ำผลไม้ยูสุสดชื่น รสเปรี้ยวหวาน',
                'price' => 59.00,
                'sort_order' => 2,
            ],
            [
                'category_id' => 6,
                'name' => 'โซจู',
                'name_en' => 'Soju',
                'slug' => 'soju',
                'description' => 'เหล้าสาเกเกาหลี (Original)',
                'price' => 129.00,
                'sort_order' => 3,
            ],
            
            // Desserts
            [
                'category_id' => 7,
                'name' => 'บิงซู',
                'name_en' => 'Bingsu',
                'slug' => 'bingsu',
                'description' => 'น้ำแข็งไสเกาหลีราดนม โรยท็อปปิ้ง',
                'ingredients' => 'น้ำแข็งไส, นม, ผลไม้, ถั่วแดง, โมจิ',
                'price' => 129.00,
                'is_popular' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => 7,
                'name' => 'ฮอตต็อก',
                'name_en' => 'Hotteok',
                'slug' => 'hotteok',
                'description' => 'ขนมปังแพนเค้กเกาหลีไ ส้ถั่วแดง',
                'ingredients' => 'แป้ง, ถั่วแดง, น้ำตาล, อบเชย',
                'price' => 79.00,
                'sort_order' => 2,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}