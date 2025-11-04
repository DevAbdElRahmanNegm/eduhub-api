<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollCourseRequest extends FormRequest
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
            'pricing_plan_id' => 'required|integer|exists:pricing_plans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'pricing_plan_id.required' => 'Pricing plan ID is required',
            'pricing_plan_id.integer' => 'Pricing plan ID must be an integer',
            'pricing_plan_id.exists' => 'The selected pricing plan does not exist',
        ];
    }
}
