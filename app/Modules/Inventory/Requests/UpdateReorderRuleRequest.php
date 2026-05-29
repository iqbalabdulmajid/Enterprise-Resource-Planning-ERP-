<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReorderRuleRequest extends FormRequest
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
        $ruleId = $this->route('reorder_rule');
        $id = $ruleId instanceof \Illuminate\Database\Eloquent\Model ? $ruleId->id : $ruleId;

        return [
            'warehouse_id' => [
                'required',
                'exists:master_warehouses,id',
            ],
            'product_id' => [
                'required',
                'exists:master_products,id',
                Rule::unique('inventory_reorder_rules')->where(function ($query) {
                    return $query->where('warehouse_id', $this->warehouse_id);
                })->ignore($id),
            ],
            'min_qty' => ['required', 'numeric', 'min:0'],
            'max_qty' => ['required', 'numeric', 'min:0', 'gte:min_qty'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.unique' => 'Aturan pemesanan ulang untuk produk ini di gudang terpilih sudah terdaftar.',
            'max_qty.gte' => 'Jumlah maksimum harus lebih besar atau sama dengan jumlah minimum.',
        ];
    }
}
