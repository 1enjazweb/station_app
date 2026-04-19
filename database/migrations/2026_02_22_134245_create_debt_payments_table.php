<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('debt_payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('station_id')->constrained('stations')->onDelete('cascade');
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->decimal('amount_paid', 15, 2); // المبلغ المدفوع
        $table->string('payment_method'); // كاش، بنكيلي، إلخ
        $table->string('note')->nullable(); // ملاحظات اختيارية
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};
