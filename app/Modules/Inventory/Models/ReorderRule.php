<?php

namespace App\Modules\Inventory\Models;

use App\Modules\Master\Models\Warehouse;
use App\Modules\Master\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReorderRule extends Model
{
    use HasFactory;

    protected $table = 'inventory_reorder_rules';

    protected $fillable = [
        'warehouse_id',
        'product_id',
        'min_qty',
        'max_qty',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'min_qty' => 'decimal:2',
            'max_qty' => 'decimal:2',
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
