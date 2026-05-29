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
        Schema::create('inventory_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('warehouse_id')->constrained('master_warehouses')->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['draft', 'completed', 'cancelled'])->default('draft');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inventory_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_opname_id')->constrained('inventory_opnames')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products')->cascadeOnDelete();
            $table->decimal('system_qty', 12, 2)->default(0.00);
            $table->decimal('actual_qty', 12, 2)->default(0.00);
            $table->decimal('variance', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_opname_items');
        Schema::dropIfExists('inventory_opnames');
    }
};
