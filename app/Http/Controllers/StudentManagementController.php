<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveStudentRequest;
use App\Http\Requests\StudentPasswordRequest;
use App\Models\User;
use App\Models\StudentPayment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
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
            ->when($status === 'active', fn ($query) => $query->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today())))
            ->when($status === 'inactive', fn ($query) => $query->where(fn ($query) => $query->where('is_active', false)
                ->orWhereDate('expires_at', '<', today())))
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
        $student = new User($request->safe()->only(['name', 'username', 'email']));
        $student->password = Hash::make($request->validated('password'));
        $student->is_active = $request->boolean('is_active');
        $student->expires_at = $this->expiration($request);
        $this->save($student);

        return to_route('admin.students.index')->with('status', 'تم إنشاء حساب الطالب.');
    }

    public function edit(User $student): View
    {
        $summary = [
            'paymentsCount' => $student->payments()->count(),
            'paymentsTotal' => $student->payments()->sum('amount'),
            'completedLessons' => $student->lessonProgress()->count(),
            'submittedExams' => DB::table('exam_attempts')->where('user_id', $student->id)->whereNotNull('submitted_at')->count(),
            'unreadNotifications' => $student->studentNotifications()->whereNull('read_at')->count(),
        ];

        return view('admin.students.form', compact('student', 'summary'));
    }

    public function update(SaveStudentRequest $request, User $student): RedirectResponse
    {
        DB::transaction(function () use ($request, $student): void {
            $locked = User::query()->lockForUpdate()->findOrFail($student->id);
            $locked->fill($request->safe()->only(['name', 'username', 'email']));
            if ($locked->isDirty('email')) {
                $locked->email_verified_at = null;
            }
            if ($request->filled('expiry_mode')) {
                $locked->expires_at = $this->expiration($request);
            }
            $this->setActive($locked, $request->boolean('is_active'));
        });

        return to_route('admin.students.index')->with('status', 'تم تحديث بيانات الطالب.');
    }

    public function passwordForm(User $student): View
    {
        return view('admin.students.password', compact('student'));
    }

    public function payments(User $student): View
    {
        $payments = $student->payments()->latest('paid_at')->latest('id')->paginate(20);
        $total = $student->payments()->sum('amount');

        return view('admin.students.payments', compact('student', 'payments', 'total'));
    }

    public function storePayment(Request $request, User $student): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'paid_at' => ['required', 'date_format:Y-m-d'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        DB::transaction(function () use ($student, $data): void {
            $student->payments()->create($data)->notifyStudent();
        });

        return to_route('admin.students.payments', $student)->with('status', 'تم تسجيل الدفعة.');
    }

    public function receipt(User $student, StudentPayment $payment): View
    {
        abort_unless($payment->student_id === $student->id, 404);

        return view('admin.students.receipt', compact('student', 'payment'));
    }

    public function destroyPayment(Request $request, User $student, StudentPayment $payment): RedirectResponse
    {
        abort_unless($payment->student_id === $student->id, 404);
        $request->validate(['confirmed' => ['accepted']]);
        $payment->delete();

        return to_route('admin.students.payments', $student)->with('status', 'تم حذف الدفعة.');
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

    private function expiration(SaveStudentRequest $request): ?Carbon
    {
        return match ($request->input('expiry_mode', 'none')) {
            'date' => Carbon::parse($request->validated('expires_at')),
            'days' => today()->addDays((int) $request->validated('expiry_days')),
            'months' => today()->addMonthsNoOverflow((int) $request->validated('expiry_months')),
            default => null,
        };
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
