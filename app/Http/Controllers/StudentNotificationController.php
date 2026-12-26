<?php

namespace App\Http\Controllers;

use App\Models\StudentNotification;
use App\Models\StudentPayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentNotificationController extends Controller
{
    public function adminIndex(): View
    {
        $recipient = request()->query('recipient');
        $recipient = is_string($recipient) && ctype_digit($recipient)
            && User::query()->where('role', User::STUDENT)->whereKey((int) $recipient)->exists() ? $recipient : null;

        return view('admin.notifications.index', [
            'recipient' => $recipient,
            'students' => User::query()->where('role', User::STUDENT)->orderBy('name')->get(['id', 'name', 'username']),
            'notifications' => StudentNotification::query()->where('type', 'message')
                ->with('student:id,name')->latest('id')->paginate(20),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient' => ['required', 'string'],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:3000'],
        ]);

        if ($data['recipient'] === 'all') {
            User::query()->where('role', User::STUDENT)->orderBy('id')->chunkById(200, function ($students) use ($data): void {
                foreach ($students as $student) {
                    $student->studentNotifications()->create([
                        'title' => $data['title'], 'body' => $data['body'], 'type' => 'message',
                    ]);
                }
            });
        } else {
            abort_unless(ctype_digit($data['recipient']), 422);
            $student = User::query()->where('role', User::STUDENT)->findOrFail((int) $data['recipient']);
            $student->studentNotifications()->create([
                'title' => $data['title'], 'body' => $data['body'], 'type' => 'message',
            ]);
        }

        return to_route('admin.notifications.index')->with('status', 'تم إرسال الإشعار.');
    }

    public function studentIndex(Request $request): View
    {
        return view('student.notifications', [
            'notifications' => $request->user()->studentNotifications()->latest('id')->paginate(20),
            'unreadCount' => $request->user()->studentNotifications()->whereNull('read_at')->count(),
        ]);
    }

    public function markRead(Request $request, StudentNotification $notification): RedirectResponse
    {
        abort_unless($notification->student_id === $request->user()->id, 404);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->studentNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back();
    }

    public function studentReceipt(Request $request, StudentPayment $payment): View
    {
        abort_unless($payment->student_id === $request->user()->id, 404);

        return view('admin.students.receipt', [
            'student' => $request->user(),
            'payment' => $payment,
            'backUrl' => route('student.notifications.index'),
        ]);
    }
}
