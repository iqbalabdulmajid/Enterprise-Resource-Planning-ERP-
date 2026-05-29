<?php

namespace App\Modules\Master\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWarehouseRequest extends FormRequest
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
        $warehouse = $this->route('warehouse');
        $warehouseId = $warehouse instanceof \Illuminate\Database\Eloquent\Model ? $warehouse->id : $warehouse;

        return [
            'code' => ['required', 'string', 'max:50', "unique:master_warehouses,code,{$warehouseId}"],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string'],
        ];
    }
}
