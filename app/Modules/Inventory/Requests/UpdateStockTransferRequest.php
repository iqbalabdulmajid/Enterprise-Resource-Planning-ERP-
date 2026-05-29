<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'source_warehouse_id' => ['required', 'exists:master_warehouses,id'],
            'destination_warehouse_id' => ['required', 'exists:master_warehouses,id', 'different:source_warehouse_id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:draft,completed,cancelled'],
            'description' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:master_products,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
