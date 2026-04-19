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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('station_id')->constrained('stations')->onDelete('cascade');
        $table->enum('transaction_type', ['direct', 'debt']); // بيع مباشر أو دين
        $table->string('fuel_type'); // نوع الوقود
        $table->decimal('amount', 10, 2); // المبلغ
        $table->string('payment_method'); // كاش أو اسم الحساب
        $table->string('receipt_image')->nullable(); // مسار صورة الوصل
        $table->foreignId('customer_id')->nullable()->constrained('customers'); // الزبون في حال الدين
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
