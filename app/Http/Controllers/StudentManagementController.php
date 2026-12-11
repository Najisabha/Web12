<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveStudentRequest;
use App\Http\Requests\StudentPasswordRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 255) : '';
        $status = $request->query('status');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : '';
        $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';

        $students = User::query()->where('role', User::STUDENT)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($pattern): void {
                $query->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("username LIKE ? ESCAPE '!'", [strtolower($pattern)]);
            }))
            ->when($status !== '', fn ($query) => $query->where('is_active', $status === 'active'))
            ->orderBy('name')->orderBy('id')->paginate(15)
            ->appends(array_filter(['q' => $search, 'status' => $status], fn ($value) => $value !== ''));

        return view('admin.students.index', compact('students', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.students.form', ['student' => new User]);
    }

    public function store(SaveStudentRequest $request): RedirectResponse
    {
        $student = new User($request->safe()->only(['name', 'username']));
        $student->password = Hash::make($request->validated('password'));
        $student->is_active = $request->boolean('is_active');
        $this->save($student);

        return to_route('admin.students.index')->with('status', 'تم إنشاء حساب الطالب.');
    }

    public function edit(User $student): View
    {
        return view('admin.students.form', compact('student'));
    }

    public function update(SaveStudentRequest $request, User $student): RedirectResponse
    {
        DB::transaction(function () use ($request, $student): void {
            $locked = User::query()->lockForUpdate()->findOrFail($student->id);
            $locked->fill($request->safe()->only(['name', 'username']));
            $this->setActive($locked, $request->boolean('is_active'));
        });

        return to_route('admin.students.index')->with('status', 'تم تحديث بيانات الطالب.');
    }

    public function passwordForm(User $student): View
    {
        return view('admin.students.password', compact('student'));
    }

    public function resetPassword(StudentPasswordRequest $request, User $student): RedirectResponse
    {
        $student->increment('session_version', 1, [
            'password' => Hash::make($request->validated('password')),
            'remember_token' => null,
        ]);

        return to_route('admin.students.index')->with('status', 'تمت إعادة تعيين كلمة المرور.');
    }

    public function status(Request $request, User $student): RedirectResponse
    {
        $request->validate(['is_active' => ['required', 'boolean']], ['is_active.*' => 'اختر حالة حساب صالحة.']);
        DB::transaction(function () use ($request, $student): void {
            $locked = User::query()->lockForUpdate()->findOrFail($student->id);
            $this->setActive($locked, $request->boolean('is_active'));
        });

        return to_route('admin.students.index')->with('status', 'تم تحديث حالة الحساب.');
    }

    public function destroy(Request $request, User $student): RedirectResponse
    {
        $request->validate(['confirmed' => ['accepted']], ['confirmed.accepted' => 'أكّد حذف حساب الطالب.']);
        $student->delete();

        return to_route('admin.students.index')->with('status', 'تم حذف حساب الطالب.');
    }

    private function setActive(User $student, bool $active): void
    {
        if ($student->is_active && ! $active) {
            $student->session_version++;
            $student->remember_token = null;
        }

        $student->is_active = $active;
        $this->save($student);
    }

    private function save(User $student): void
    {
        try {
            $student->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['username' => 'اسم المستخدم غير متاح.']);
        }
    }
}
