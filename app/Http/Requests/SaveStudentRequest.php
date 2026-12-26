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
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student?->id)],
            'username' => [
                'bail', 'required', 'string', 'regex:/\A[a-z0-9_-]{3,40}\z/',
                Rule::notIn([strtolower(trim((string) config('admin.username')))]),
                $unique,
            ],
            'is_active' => ['required', 'boolean'],
            'expiry_mode' => ['nullable', Rule::in(['none', 'date', 'days', 'months'])],
            'expires_at' => ['required_if:expiry_mode,date', 'nullable', 'date_format:Y-m-d'],
            'expiry_days' => ['required_if:expiry_mode,days', 'nullable', 'integer', 'min:1', 'max:36500'],
            'expiry_months' => ['required_if:expiry_mode,months', 'nullable', 'integer', 'min:1', 'max:1200'],
        ];

        return $student ? $rules : $rules + parent::rules();
    }

    public function messages(): array
    {
        return [
            'name.*' => 'أدخل الاسم الكامل على ألا يتجاوز 255 حرفًا.',
            'email.*' => 'أدخل بريدًا إلكترونيًا صالحًا وغير مستخدم.',
            'username.required' => 'أدخل اسم المستخدم.',
            'username.string' => 'أدخل اسم مستخدم صالحًا.',
            'username.regex' => 'استخدم من 3 إلى 40 حرفًا لاتينيًا أو رقمًا أو شرطة أو شرطة سفلية.',
            'username.unique' => 'اسم المستخدم غير متاح.',
            'username.not_in' => 'اسم المستخدم غير متاح.',
            'is_active.*' => 'اختر حالة حساب صالحة.',
            'expiry_mode.*' => 'اختر طريقة صالحة لتحديد انتهاء الحساب.',
            'expires_at.*' => 'أدخل تاريخ انتهاء صالحًا.',
            'expiry_days.*' => 'أدخل عدد أيام صحيحًا بين 1 و36500.',
            'expiry_months.*' => 'أدخل عدد أشهر صحيحًا بين 1 و1200.',
        ] + parent::messages();
    }
}
