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
        Schema::create('inventory_reorder_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('master_warehouses')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products')->cascadeOnDelete();
            $table->decimal('min_qty', 12, 2)->default(0.00);
            $table->decimal('max_qty', 12, 2)->default(0.00);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['warehouse_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_reorder_rules');
    }
};
