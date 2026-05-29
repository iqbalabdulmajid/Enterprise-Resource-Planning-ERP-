<?php

namespace App\Modules\Sales\Models;

use App\Modules\Master\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryItem extends Model
{
    protected $table = 'sales_delivery_items';

    protected $fillable = [
        'delivery_id',
        'product_id',
        'qty',
    ];

    protected function casts(): array
    {
        return ['qty' => 'decimal:2'];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
