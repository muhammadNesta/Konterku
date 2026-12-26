<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id(); $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('movement_type',['restock','sale','adjustment']); $table->unsignedInteger('quantity');
            $table->unsignedInteger('stock_before'); $table->unsignedInteger('stock_after');
            $table->string('reference',100)->nullable(); $table->string('note',500)->nullable(); $table->timestamps();
            $table->index(['movement_type','created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('stock_movements'); }
};
