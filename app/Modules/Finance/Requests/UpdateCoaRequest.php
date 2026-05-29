<?php

namespace App\Modules\Finance\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCoaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $coa = $this->route('coa');
        $coaId = $coa ? $coa->id : $this->route('coas');

        return [
            'code' => ['required', 'string', Rule::unique('finance_coas', 'code')->ignore($coaId)],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:asset,liability,equity,revenue,expense'],
            'parent_id' => ['nullable', 'integer', 'exists:finance_coas,id'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }
}
