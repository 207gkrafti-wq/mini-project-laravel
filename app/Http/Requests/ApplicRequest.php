<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ApplicRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "course" => "required",
            "date" => "required",
            "payment" => "required",
        ];
    }
    public function messages(): array
    {
        return [
            'course.required' => 'Поле Название курса обязательно для ввода',
            'date.required' => 'Поле Дата начала обязательно для ввода',
            'payment.required' => 'Поле Способ оплаты обязательно для ввода',
        ];
    }
}
