<?php

namespace App\Modules\Category\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryWaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Example:
            'title' => [
                'required',
                'min:2',
                 Rule::unique('category_waves', 'title')->ignore($this->route('id')),
                'string', 
                'max:255'
            ],
            // 'description' => ['nullable', 'string'],
            // 'start_date' => ['required', 'date'],
            // 'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            // Example:
            // 'title.required' => 'The title is required.',
            // 'end_date.after_or_equal' => 'The end date must be after the start date.',
        ];
    }
}
