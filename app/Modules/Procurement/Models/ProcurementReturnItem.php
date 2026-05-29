<?php

namespace App\Modules\Procurement\Models;

use App\Modules\Master\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementReturnItem extends Model
{
    protected $table = 'procurement_return_items';

    protected $fillable = ['return_id', 'product_id', 'qty'];

    protected function casts(): array
    {
        return ['qty' => 'decimal:2'];
    }

    public function procurementReturn(): BelongsTo
    {
        return $this->belongsTo(ProcurementReturn::class, 'return_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
