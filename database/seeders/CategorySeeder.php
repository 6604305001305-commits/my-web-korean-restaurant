<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'อาหารจานหลัก',
                'name_en' => 'Main Dishes',
                'slug' => 'main-dishes',
                'description' => 'เมนูอาหารจานหลักของเกาหลี',
                'sort_order' => 1,
            ],
            [
                'name' => 'บิบิมบับ',
                'name_en' => 'Bibimbap',
                'slug' => 'bibimbap',
                'description' => 'ข้าวยำเกาหลี คลุกเคล้าด้วยผักและเนื้อสัตว์',
                'sort_order' => 2,
            ],
            [
                'name' => 'ซุป & สตูว์',
                'name_en' => 'Soups & Stews',
                'slug' => 'soups-stews',
                'description' => 'ซุปและสตูว์เกาหลีแสนอร่อย',
                'sort_order' => 3,
            ],
            [
                'name' => 'อาหารทอด',
                'name_en' => 'Fried Dishes',
                'slug' => 'fried-dishes',
                'description' => 'เมนูอาหารทอดกรอบ',
                'sort_order' => 4,
            ],
            [
                'name' => 'เครื่องเคียง',
                'name_en' => 'Side Dishes',
                'slug' => 'side-dishes',
                'description' => 'เครื่องเคียงและกิมจิ',
                'sort_order' => 5,
            ],
            [
                'name' => 'เครื่องดื่ม',
                'name_en' => 'Beverages',
                'slug' => 'beverages',
                'description' => 'เครื่องดื่มเกาหลี',
                'sort_order' => 6,
            ],
            [
                'name' => 'ของหวาน',
                'name_en' => 'Desserts',
                'slug' => 'desserts',
                'description' => 'ขนมและของหวานเกาหลี',
                'sort_order' => 7,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}