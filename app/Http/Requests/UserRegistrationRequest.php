<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRegistrationRequest extends FormRequest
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
        return
            [
                "name" => "required|string|min:3",
                "email" => "required|email|unique:users,email",
                "password" => "required|string|min:8"
            ];
    }


    public function messages(): array
    {
        return [
            "name.required" => "الاسم مطلوب",
            "email.required" => "الإيميل مطلوب",
            "email.email" => "يرجى إدخال إيميل صحيح",
            "email.unique" => "الإيميل مسجل مسبقاً",
            "password.required" => "كلمة السر مطلوبة",
            "password.min" => "كلمة السر يجب ألا تقل عن 8 أحرف",
            "name.min" => "الأسم يجب ألا يقل عن 3 أحرف",
        ];
    }
}
