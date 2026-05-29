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
        Schema::create('procurement_rfqs', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('procurement_request_id')->nullable()->constrained('procurement_requests')->nullOnDelete();
            $table->date('date');
            $table->enum('status', ['draft', 'sent', 'completed', 'cancelled'])->default('draft');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('procurement_rfq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_rfq_id')->constrained('procurement_rfqs')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('master_products');
            $table->decimal('qty', 12, 2)->default(1.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_rfq_items');
        Schema::dropIfExists('procurement_rfqs');
    }
};
