<?php

namespace App\Modules\Inventory\Models;

use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    use HasFactory;

    protected $table = 'inventory_stock_ledgers';

    protected $fillable = [
        'warehouse_id',
        'product_id',
        'qty_before',
        'qty_change',
        'qty_after',
        'reference_type',
        'reference_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'qty_before' => 'decimal:2',
            'qty_change' => 'decimal:2',
            'qty_after' => 'decimal:2',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
