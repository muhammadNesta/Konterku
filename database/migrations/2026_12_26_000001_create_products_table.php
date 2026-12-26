<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); $table->string('sku',50)->unique(); $table->string('name',150);
            $table->enum('product_type',['physical','pulsa','data'])->default('physical');
            $table->string('category',100)->nullable(); $table->string('operator',80)->nullable();
            $table->text('description')->nullable(); $table->decimal('cost_price',14,2)->default(0);
            $table->decimal('selling_price',14,2)->default(0); $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock')->default(0); $table->boolean('tracks_stock')->default(true);
            $table->boolean('is_active')->default(true); $table->timestamps(); $table->index(['product_type','is_active']);
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
