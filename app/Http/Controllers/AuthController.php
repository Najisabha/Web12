<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $key = 'web12:login:'.hash('sha256', $credentials['username'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['username' => 'محاولات كثيرة. حاول مجددًا بعد '.RateLimiter::availableIn($key).' ثانية.']);
        }

        if (strlen($credentials['password']) > 72 || str_contains($credentials['password'], "\0")
            || ! Auth::attemptWhen($credentials, fn (User $user) => $user->role === User::ADMIN || $user->canAccessStudentArea())) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['username' => 'تعذّر تسجيل الدخول. تحقّق من بيانات الدخول وحالة الحساب.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = $request->user();
        if ($user->role === User::STUDENT) {
            $request->session()->put('student_session_version', $user->session_version);
        }

        return to_route($user->dashboardRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
