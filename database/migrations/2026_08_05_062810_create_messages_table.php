<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
   Schema::create('messages', function (Blueprint $table) {
    $table->id();
    $table->string('name');                 // اسم الزائر
    $table->string('email');                // البريد الإلكتروني
    $table->string('phone')->nullable();    // رقم الجوال (اختياري)
    $table->string('subject')->nullable();  // موضوع الرسالة
    $table->text('message');                // نص الرسالة
    $table->boolean('is_read')->default(false);
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
