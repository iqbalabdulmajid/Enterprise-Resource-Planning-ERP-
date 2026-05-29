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
        Schema::create('inventory_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('master_warehouses')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products')->cascadeOnDelete();
            $table->decimal('qty', 12, 2)->default(0.00);
            $table->timestamps();

            $table->unique(['warehouse_id', 'product_id']);
        });

        Schema::create('inventory_stock_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('master_warehouses')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products')->cascadeOnDelete();
            $table->decimal('qty_before', 12, 2);
            $table->decimal('qty_change', 12, 2);
            $table->decimal('qty_after', 12, 2);
            $table->string('reference_type');
            $table->unsignedBigInteger('reference_id');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_stock_ledgers');
        Schema::dropIfExists('inventory_stocks');
    }
};
