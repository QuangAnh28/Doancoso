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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

        $table->string('invoice_code')->unique();
        $table->dateTime('sale_date');

        $table->decimal('subtotal', 12, 0)->default(0);
        $table->integer('points_used')->default(0);
        $table->decimal('discount_from_points', 12, 0)->default(0);
        $table->decimal('final_total', 12, 0)->default(0);
        $table->integer('points_earned')->default(0);

        $table->text('notes')->nullable();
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
