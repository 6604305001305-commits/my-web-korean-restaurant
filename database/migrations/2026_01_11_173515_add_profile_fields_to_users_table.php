<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');     // เบอร์โทร
            $table->date('birthdate')->nullable()->after('phone');   // วันเกิด
            $table->text('address')->nullable()->after('birthdate'); // ที่อยู่
            $table->string('profile_photo_path')->nullable()->after('password'); // รูปโปรไฟล์ (เผื่อไว้)
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'birthdate', 'address', 'profile_photo_path']);
        });
    }
};
