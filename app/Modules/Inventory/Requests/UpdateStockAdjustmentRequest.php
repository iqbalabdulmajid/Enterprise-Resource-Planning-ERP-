<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockAdjustmentRequest extends FormRequest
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
            'warehouse_id' => ['required', 'exists:master_warehouses,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:draft,completed,cancelled'],
            'description' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:master_products,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.type' => ['required', 'in:in,out'],
        ];
    }
}
