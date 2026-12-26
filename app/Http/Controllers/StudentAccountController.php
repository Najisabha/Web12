<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentAccountController extends Controller
{
    public function edit(): View
    {
        return view('student.account');
    }

    public function update(Request $request): RedirectResponse
    {
        if (is_string($request->input('username'))) {
            $request->merge(['username' => strtolower(trim($request->input('username')))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'regex:/\A[a-z0-9_-]{3,40}\z/',
                Rule::notIn([strtolower(trim((string) config('admin.username')))]),
                Rule::unique('users', 'username')->ignore($request->user()->id),
            ],
            'password_current' => ['required', 'current_password:web'],
        ]);

        $student = $request->user();
        $student->fill(['name' => $data['name'], 'username' => $data['username']]);
        try {
            $student->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'اسم المستخدم غير متاح.']);
        }

        return to_route('student.account.edit')->with('status', 'تم تحديث بيانات الحساب.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'string', 'min:8', 'confirmed',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('استخدم كلمة مرور صالحة لا تتجاوز 72 بايت.');
                    }
                },
            ],
        ]);

        $student = $request->user();
        $student->password = Hash::make($data['password']);
        $student->session_version++;
        $student->remember_token = null;
        $student->save();
        $request->session()->put('student_session_version', $student->session_version);
        $request->session()->regenerate();

        return to_route('student.account.edit')->with('status', 'تم تغيير كلمة المرور.');
    }
}
