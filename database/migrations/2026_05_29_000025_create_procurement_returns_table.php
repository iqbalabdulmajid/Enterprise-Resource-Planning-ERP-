<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_returns', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('purchase_order_id')->nullable()->constrained('procurement_purchase_orders')->nullOnDelete();
            $table->foreignId('supplier_id')->constrained('master_suppliers');
            $table->foreignId('warehouse_id')->constrained('master_warehouses');
            $table->date('date');
            $table->enum('status', ['draft', 'confirmed', 'completed'])->default('draft');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('procurement_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_id')->constrained('procurement_returns')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products');
            $table->decimal('qty', 12, 2)->default(1.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_return_items');
        Schema::dropIfExists('procurement_returns');
    }
};
