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
            Schema::create('stocks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('station_id')->constrained()->onDelete('cascade'); // ربط المخزون بالمحطة
        $table->string('type'); // النوع (بنزين، ديزل، إلخ)
        $table->integer('quantity'); // الكمية
        $table->decimal('price', 8, 2); // السعر
        $table->timestamps();
    });

           
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
