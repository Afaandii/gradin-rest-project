<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'vechile_type' => ['required', 'string', 'max:50'],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'level' => ['required', 'integer', 'between:1,5'],
            'rating' => ['nullable', 'numeric', 'between:0,5'],
            'task_status' => ['nullable', 'string', 'max:50'],
            'courier_status' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'level.between' => 'Kurir level harus berada di antara 1 dan 5.',
        ];
    }
}
