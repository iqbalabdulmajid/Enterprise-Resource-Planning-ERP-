<?php

namespace App\Modules\Master\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
        $category = $this->route('category');
        $categoryId = $category instanceof \Illuminate\Database\Eloquent\Model ? $category->id : $category;

        return [
            'code' => ['required', 'string', 'max:50', "unique:master_categories,code,{$categoryId}"],
            'name' => ['required', 'string', 'max:150'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string'],
        ];
    }
}
