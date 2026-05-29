<?php

namespace App\Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReconciliationItem extends Model
{
    protected $table = 'finance_bank_reconciliation_items';

    protected $fillable = [
        'bank_reconciliation_id',
        'journal_item_id',
        'is_cleared',
    ];

    protected function casts(): array
    {
        return [
            'is_cleared' => 'boolean',
        ];
    }

    public function bankReconciliation(): BelongsTo
    {
        return $this->belongsTo(BankReconciliation::class, 'bank_reconciliation_id');
    }

    public function journalItem(): BelongsTo
    {
        return $this->belongsTo(JournalItem::class, 'journal_item_id');
    }
}
