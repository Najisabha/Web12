<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterStudentRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginRequest $request): RedirectResponse
    {
        $role = $request->routeIs('admin.login.store') ? User::ADMIN : User::STUDENT;
        $credentials = $request->validated();
        $key = 'web12:login:'.hash('sha256', $role.'|'.$credentials['username'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['username' => 'محاولات كثيرة. حاول مجددًا بعد '.RateLimiter::availableIn($key).' ثانية.']);
        }

        if (strlen($credentials['password']) > 72 || str_contains($credentials['password'], "\0")
            || ! Auth::attempt($credentials + ['role' => $role])) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return to_route($request->user()->dashboardRoute());
    }

    public function register(RegisterStudentRequest $request): RedirectResponse
    {
        try {
            $user = User::create($request->validated());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'اسم المستخدم غير متاح.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('student.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
