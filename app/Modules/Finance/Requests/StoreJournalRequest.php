<?php

namespace App\Modules\Finance\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJournalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:2'],
            'items.*.coa_id' => ['required', 'integer', 'exists:finance_coas,id'],
            'items.*.debit' => ['required', 'numeric', 'min:0'],
            'items.*.credit' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            $totalDebit = 0;
            $totalCredit = 0;

            foreach ($items as $item) {
                $totalDebit += (float) ($item['debit'] ?? 0);
                $totalCredit += (float) ($item['credit'] ?? 0);
            }

            if (abs($totalDebit - $totalCredit) > 0.001) {
                $validator->errors()->add('items', 'Total Debit harus sama dengan total Kredit (Jurnal tidak seimbang).');
            }

            if ($totalDebit <= 0 && $totalCredit <= 0) {
                $validator->errors()->add('items', 'Total nilai Debit/Kredit harus lebih besar dari 0.');
            }
        });
    }
}
