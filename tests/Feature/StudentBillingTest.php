<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Date;
use Tests\IsolatedDatabase;
use Tests\TestCase;

class StudentBillingTest extends TestCase
{
    use IsolatedDatabase;

    public function test_existing_receipts_reach_only_their_owner_without_repeating_read_notifications(): void
    {
        $student = User::factory()->create();
        $first = $student->payments()->create(['amount' => '200.00', 'paid_at' => '2026-12-24']);
        $second = $student->payments()->create(['amount' => '75.00', 'paid_at' => '2026-12-25']);
        $migration = require database_path('migrations/2026_12_26_000003_backfill_payment_notifications.php');
        $migration->up();

        $this->actingAs($student)->get('/')->assertOk()->assertSee('الإشعارات، 2 غير مقروء')
            ->assertSee('200.00')->assertSee('75.00');
        $this->get('/student/notifications')->assertOk()
            ->assertSee(route('student.payments.receipt', $first))
            ->assertSee(route('student.payments.receipt', $second));

        $this->post('/student/notifications/read-all')->assertRedirect();
        $migration->up();
        $this->assertSame(2, $student->studentNotifications()->whereNotNull('read_at')->count());
        $this->assertDatabaseCount('student_notifications', 2);
        $this->actingAs(User::factory()->create())->get('/student/notifications')
            ->assertOk()->assertDontSee('تم تسجيل دفعتك');
    }

    public function test_admin_records_payments_and_student_cannot_access_them(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $student = User::factory()->create();
        $url = '/admin/students/'.$student->id.'/payments';

        $this->actingAs($student)->get($url)->assertForbidden();
        $this->post($url, ['amount' => '12.50', 'paid_at' => '2026-12-26'])->assertForbidden();
        $this->actingAs($admin)->post($url, ['amount' => '12.50', 'paid_at' => '2026-12-26', 'note' => 'الدفعة الأولى'])->assertRedirect($url);
        $this->post($url, ['amount' => '7.25', 'paid_at' => '2026-12-27'])->assertRedirect($url);
        $this->assertSame(2, $student->studentNotifications()->where('type', 'payment')->count());
        $this->post($url, ['amount' => '-2', 'paid_at' => '2026-12-27'])->assertSessionHasErrors('amount');
        $this->get($url)->assertOk()->assertSee('19.75')->assertSee('الدفعة الأولى');
        $payment = $student->payments()->firstOrFail();
        $receipt = $url.'/'.$payment->id.'/receipt';
        $this->get($receipt)->assertOk()->assertSee('وصل استلام')->assertSee('CDI Academy')->assertSee('web12/CDI.png')
            ->assertSee('WEB12-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT))
            ->assertSee($student->name)->assertSee('12.50')->assertSee('2026-12-26')
            ->assertSee('تاريخ التسجيل في الدورة')->assertSee($student->created_at->toDateString());
        $other = User::factory()->create();
        $this->get('/admin/students/'.$other->id.'/payments/'.$payment->id.'/receipt')->assertNotFound();
        $this->actingAs($student)->get($receipt)->assertForbidden();
        $this->get('/student/payments/'.$payment->id.'/receipt')->assertOk()->assertSee('12.50');
        $this->get('/student/payments/'.$student->payments()->whereKeyNot($payment->id)->firstOrFail()->id.'/receipt')->assertOk();
        $this->actingAs($other)->get('/student/payments/'.$payment->id.'/receipt')->assertNotFound();
        $this->actingAs($admin);
        $this->delete($url.'/'.$payment->id)->assertSessionHasErrors('confirmed');
        $this->delete($url.'/'.$payment->id, ['confirmed' => 'yes'])->assertRedirect($url);
        $this->assertDatabaseCount('student_payments', 1);
    }

    public function test_admin_can_send_notifications_and_students_read_only_their_own(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $first = User::factory()->create();
        $second = User::factory()->create();

        $this->actingAs($first)->get('/admin/notifications')->assertForbidden();
        $this->post('/admin/notifications', ['recipient' => 'all', 'title' => 'تنبيه', 'body' => 'رسالة'])->assertForbidden();
        $this->actingAs($admin)->get('/admin/notifications')->assertOk();
        $this->get('/admin/notifications?recipient='.$first->id)
            ->assertOk()->assertSee('value="'.$first->id.'" selected', false);
        $this->post('/admin/notifications', ['recipient' => (string) $first->id, 'title' => 'خاص', 'body' => 'للأول فقط'])
            ->assertRedirect('/admin/notifications');
        $this->post('/admin/notifications', ['recipient' => 'all', 'title' => 'عام', 'body' => 'للجميع'])
            ->assertRedirect('/admin/notifications');
        $this->assertSame(2, $first->studentNotifications()->count());
        $this->assertSame(1, $second->studentNotifications()->count());

        $private = $first->studentNotifications()->where('title', 'خاص')->firstOrFail();
        $this->actingAs($second)->get('/student/notifications')->assertOk()->assertSee('عام')->assertDontSee('للأول فقط');
        $this->get('/student/dashboard')->assertOk()->assertSee('الإشعارات، 1 غير مقروء');
        $this->post('/student/notifications/'.$private->id.'/read')->assertNotFound();
        $this->actingAs($first)->get('/student/notifications')->assertOk()->assertSee('خاص')->assertSee('عام');
        $this->post('/student/notifications/'.$private->id.'/read')->assertRedirect();
        $this->assertNotNull($private->fresh()->read_at);
        $this->post('/student/notifications/read-all')->assertRedirect();
        $this->assertSame(0, $first->studentNotifications()->whereNull('read_at')->count());
        $this->assertSame(1, $second->studentNotifications()->whereNull('read_at')->count());
    }

    public function test_expired_account_cannot_log_in_or_keep_using_a_session(): void
    {
        Date::setTestNow('2026-12-26 12:00:00');
        try {
            $admin = User::factory()->create(['role' => User::ADMIN]);
            $student = User::factory()->create(['password' => 'password-example']);
            $url = '/admin/students/'.$student->id;

            $this->actingAs($admin)->patch($url, [
                'name' => $student->name, 'username' => $student->username,
                'is_active' => 1, 'expiry_mode' => 'days', 'expiry_days' => 2,
            ])->assertRedirect('/admin/students');
            $this->assertSame('2026-12-28', $student->fresh()->expires_at->toDateString());
            $this->post('/logout');
            $this->post('/login', ['username' => $student->username, 'password' => 'password-example'])->assertRedirect('/student/dashboard');
            Date::setTestNow('2026-12-29 00:00:00');
            $this->get('/student/dashboard')->assertRedirect('/login');
            $this->assertGuest();
            $this->post('/login', ['username' => $student->username, 'password' => 'password-example'])->assertSessionHasErrors('username');
        } finally {
            Date::setTestNow();
        }
    }
}
