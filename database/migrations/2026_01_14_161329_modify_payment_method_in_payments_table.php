<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // ใช้คำสั่ง SQL เพื่อเปลี่ยนประเภทคอลัมน์เป็น VARCHAR(50)
        // เพื่อให้รองรับ 'pay_later' และวิธีการจ่ายเงินอื่นๆ ในอนาคตได้หมด
        DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method VARCHAR(50) NOT NULL");
    }

    public function down()
    {
        // กรณี Rollback (ไม่ต้องทำอะไร หรือจะเปลี่ยนกลับเป็น ENUM ก็ได้)
    }
};
