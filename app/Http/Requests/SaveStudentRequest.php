<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class SaveStudentRequest extends StudentPasswordRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('username'))) {
            $this->merge(['username' => strtolower($this->input('username'))]);
        }
    }

    public function rules(): array
    {
        $student = $this->route('student');
        $unique = Rule::unique('users', 'username');
        if ($student) {
            $unique->ignore($student);
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'bail', 'required', 'string', 'regex:/\A[a-z0-9_-]{3,40}\z/',
                Rule::notIn([strtolower(trim((string) config('admin.username')))]),
                $unique,
            ],
            'is_active' => ['required', 'boolean'],
        ];

        return $student ? $rules : $rules + parent::rules();
    }

    public function messages(): array
    {
        return [
            'name.*' => 'أدخل الاسم الكامل على ألا يتجاوز 255 حرفًا.',
            'username.required' => 'أدخل اسم المستخدم.',
            'username.string' => 'أدخل اسم مستخدم صالحًا.',
            'username.regex' => 'استخدم من 3 إلى 40 حرفًا لاتينيًا أو رقمًا أو شرطة أو شرطة سفلية.',
            'username.unique' => 'اسم المستخدم غير متاح.',
            'username.not_in' => 'اسم المستخدم غير متاح.',
            'is_active.*' => 'اختر حالة حساب صالحة.',
        ] + parent::messages();
    }
}
