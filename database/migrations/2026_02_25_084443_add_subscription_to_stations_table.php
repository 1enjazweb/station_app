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
       Schema::table('stations', function (Blueprint $table) {
    $table->timestamp('trial_ends_at')->nullable(); // تاريخ انتهاء الأسبوع المجاني
    $table->boolean('is_activated')->default(false); // هل تم إدخال كود التفعيل؟
    $table->string('activation_code')->nullable(); // الكود الذي تم استخدامه
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stations', function (Blueprint $table) {
            //
        });
    }
};
