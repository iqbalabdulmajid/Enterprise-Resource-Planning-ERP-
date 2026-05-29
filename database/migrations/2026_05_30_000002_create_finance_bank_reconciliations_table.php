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
        Schema::create('finance_bank_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coa_id')->constrained('finance_coas')->cascadeOnDelete();
            $table->date('statement_date');
            $table->decimal('statement_balance', 15, 2)->default(0.00);
            $table->decimal('ledger_balance', 15, 2)->default(0.00);
            $table->decimal('difference', 15, 2)->default(0.00);
            $table->enum('status', ['draft', 'completed'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('finance_bank_reconciliation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_reconciliation_id')->constrained('finance_bank_reconciliations')->cascadeOnDelete();
            $table->foreignId('journal_item_id')->constrained('finance_journal_items')->cascadeOnDelete();
            $table->boolean('is_cleared')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_bank_reconciliation_items');
        Schema::dropIfExists('finance_bank_reconciliations');
    }
};
