<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); $table->string('invoice_number',40)->unique();
            $table->foreignId('cashier_id')->constrained('users')->restrictOnDelete();
            $table->string('customer_name',120)->nullable(); $table->decimal('total',14,2);
            $table->enum('payment_method',['cash','transfer','qris'])->default('cash');
            $table->decimal('paid_amount',14,2); $table->decimal('change_amount',14,2)->default(0);
            $table->enum('status',['paid','void'])->default('paid'); $table->timestamps(); $table->index(['status','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('sales'); }
};
