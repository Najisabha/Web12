<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Validation\Rule;

class RegisterStudentRequest extends LoginRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'bail', 'required', 'string', 'regex:/\A[a-z0-9_]{3,40}\z/',
                Rule::notIn([strtolower(trim((string) config('admin.username')))]),
                Rule::unique('users'),
            ],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'confirmed',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('استخدم كلمة مرور صالحة لا تتجاوز 72 بايت.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.*' => 'أدخل اسمك الكامل على ألا يتجاوز 255 حرفًا.',
            'username.regex' => 'استخدم من 3 إلى 40 حرفًا لاتينيًا أو رقمًا أو شرطة سفلية.',
            'username.unique' => 'اسم المستخدم غير متاح.',
            'username.not_in' => 'اسم المستخدم غير متاح.',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
        ] + parent::messages();
    }
}
