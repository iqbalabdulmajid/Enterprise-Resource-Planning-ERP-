<?php

namespace App\Modules\Master\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaxRequest extends FormRequest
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
        $tax = $this->route('tax');
        $taxId = $tax instanceof \Illuminate\Database\Eloquent\Model ? $tax->id : $tax;

        return [
            'code' => ['required', 'string', 'max:50', "unique:master_taxes,code,{$taxId}"],
            'name' => ['required', 'string', 'max:150'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string'],
        ];
    }
}
