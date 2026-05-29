<?php

namespace App\Modules\Master\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitRequest extends FormRequest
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
        $unit = $this->route('unit');
        $unitId = $unit instanceof \Illuminate\Database\Eloquent\Model ? $unit->id : $unit;

        return [
            'code' => ['required', 'string', 'max:50', "unique:master_units,code,{$unitId}"],
            'name' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string'],
        ];
    }
}
