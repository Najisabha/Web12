<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase { refreshDatabase as private runDatabaseRefresh; }

    public function refreshDatabase(): void
    {
        if (config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url')) {
            throw new \RuntimeException('Authentication tests require in-memory SQLite.');
        }

        $this->runDatabaseRefresh();
    }

    public function test_public_pages_and_guest_redirects(): void
    {
        $this->get('/')->assertOk()->assertSee('WordPress')->assertDontSee('/register')
            ->assertDontSee('/admin/login');
        $this->get('/login')->assertOk()->assertSee('تسجيل الدخول');
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'Guest'])->assertNotFound();
        $this->get('/admin/login')->assertRedirect('/login');
        $this->post('/admin/login')->assertMethodNotAllowed();
        $this->get('/student/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/students')->assertRedirect('/login');
        $this->post('/admin/students')->assertRedirect('/login');
        $this->assertDatabaseCount('users', 0);
        $this->get('/up')->assertOk();
    }

    public function test_student_login_and_logout(): void
    {
        $password = Str::random(24);
        $student = User::factory()->create(['username' => 'normal_student', 'password' => $password]);

        $this->post('/login', ['username' => 'NORMAL_STUDENT', 'password' => $password, 'role' => 'admin'])
            ->assertRedirect('/student/dashboard');
        $this->assertAuthenticatedAs($student);
        $this->get('/student/dashboard')->assertOk()->assertSee($student->name);
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/admin/students')->assertForbidden();
        $this->post('/admin/students', ['role' => 'admin'])->assertForbidden();
        $this->patch('/admin/students/'.$student->id.'/status', ['is_active' => 0])->assertForbidden();
        $this->assertDatabaseCount('users', 1);
        $this->assertTrue($student->fresh()->is_active);
        $token = session()->token();
        $this->get('/logout')->assertMethodNotAllowed();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
    }

    public function test_invalid_logins_are_throttled(): void
    {
        $password = Str::random(24);
        $student = User::factory()->create(['username' => 'rate_limited', 'password' => $password]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['username' => $student->username, 'password' => 'wrong-pass'])
                ->assertSessionHasErrors(['username' => 'تعذّر تسجيل الدخول. تحقّق من بيانات الدخول وحالة الحساب.']);
        }

        $this->post('/login', ['username' => $student->username, 'password' => $password])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_initialization_and_unified_login(): void
    {
        config(['admin.name' => 'مشرف الاختبار', 'admin.username' => 'test_admin', 'admin.password' => '']);
        $this->artisan('web12:admin')->assertFailed();
        config(['admin.password' => 'weak']);
        $this->artisan('web12:admin')->assertFailed();
        $this->assertDatabaseCount('users', 0);

        User::factory()->count(2)->create();
        $password = Str::random(20).'!aA7';
        config(['admin.password' => $password]);
        $this->artisan('web12:admin')->assertSuccessful();
        $admin = User::where('role', User::ADMIN)->sole();
        $this->artisan('web12:admin')->assertSuccessful();
        $this->assertSame($admin->password, $admin->fresh()->password);

        $password = Str::random(20).'!bB8';
        config(['admin.password' => $password]);
        $this->artisan('web12:admin')->assertSuccessful();
        $this->assertTrue(Hash::check($password, $admin->fresh()->password));
        $this->assertDatabaseCount('users', 3);

        $this->post('/login', ['username' => $admin->username, 'password' => $password])
            ->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk()->assertViewHas('studentCount', 2)->assertSee('إدارة الطلاب');
        $this->get('/student/dashboard')->assertForbidden();
    }

    public function test_admin_can_create_edit_and_search_for_students(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $password = Str::random(20);
        $input = [
            'name' => 'طالبة تجريبية',
            'username' => 'Student_One',
            'password' => $password,
            'password_confirmation' => $password,
            'is_active' => 0,
            'role' => User::ADMIN,
        ];

        $this->actingAs($admin)->get('/admin/students/create')->assertOk();
        $this->post('/admin/students', $input)->assertRedirect('/admin/students');
        $student = User::where('role', User::STUDENT)->sole();
        $this->assertSame('student_one', $student->username);
        $this->assertFalse($student->is_active);
        $this->assertNotSame($password, $student->password);
        $this->assertTrue(Hash::check($password, $student->password));

        $this->post('/admin/students', array_replace($input, ['username' => 'STUDENT_ONE']))
            ->assertSessionHasErrors(['username' => 'اسم المستخدم غير متاح.']);
        $this->post('/admin/students', array_replace($input, ['username' => 'available', 'password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
        $this->post('/admin/students', array_replace($input, ['username' => 'available', 'is_active' => 3]))
            ->assertSessionHasErrors('is_active');

        $this->get('/admin/students/'.$student->id.'/edit')->assertOk()->assertDontSee($student->password);
        $this->patch('/admin/students/'.$student->id, [
            'name' => 'اسم الطالب المعدل', 'username' => 'student_one', 'is_active' => 1,
            'role' => User::ADMIN, 'password' => 'should-not-change',
        ])->assertRedirect('/admin/students');

        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'اسم الطالب المعدل', 'is_active' => true, 'role' => User::STUDENT]);
        $this->assertSame($student->password, $student->fresh()->password);
        User::factory()->create(['username' => 'studentxone']);
        $this->get('/admin/students?q=STUDENT_ONE')->assertOk()->assertSee('اسم الطالب المعدل')->assertDontSee('studentxone');
        $this->get('/admin/students?q='.urlencode('المعدل'))->assertOk()->assertSee('student_one')->assertDontSee('studentxone');
        $this->patch('/admin/students/'.$admin->id, $input)->assertNotFound();
        $this->patch('/admin/students/'.$admin->id.'/password', $input)->assertNotFound();
        $this->delete('/admin/students/'.$admin->id, ['confirmed' => 'yes'])->assertNotFound();
    }

    public function test_deactivation_blocks_login_and_revokes_sessions_even_after_reactivation(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $password = Str::random(20);
        $student = User::factory()->create(['password' => $password]);
        $credentials = ['username' => $student->username, 'password' => $password];
        $statusUrl = '/admin/students/'.$student->id.'/status';

        $this->post('/login', $credentials)->assertRedirect('/student/dashboard');
        $version = session('student_session_version');
        $this->actingAs($admin)->patch($statusUrl, ['is_active' => 0])->assertRedirect('/admin/students');
        $this->actingAs($student->fresh())->withSession(['student_session_version' => $version])
            ->get('/student/dashboard')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', $credentials)->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->actingAs($admin)->patch($statusUrl, ['is_active' => 1])->assertRedirect('/admin/students');
        $this->actingAs($student->fresh())->withSession(['student_session_version' => $version])
            ->get('/student/dashboard')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', $credentials)->assertRedirect('/student/dashboard');
    }

    public function test_reset_password_revokes_existing_sessions_and_replaces_the_hash(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $oldPassword = Str::random(20);
        $student = User::factory()->create(['password' => $oldPassword]);
        $newPassword = Str::random(20);
        $url = '/admin/students/'.$student->id.'/password';

        $this->actingAs($admin)->get($url)->assertOk()->assertDontSee($student->password);
        $this->patch($url, ['password' => $newPassword, 'password_confirmation' => $newPassword])
            ->assertRedirect('/admin/students');
        $this->assertTrue(Hash::check($newPassword, $student->fresh()->password));
        $this->actingAs($student->fresh())->withSession(['student_session_version' => 0])
            ->get('/student/dashboard')->assertRedirect('/login');
        $this->post('/login', ['username' => $student->username, 'password' => $oldPassword])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => $student->username, 'password' => $newPassword])->assertRedirect('/student/dashboard');
    }

    public function test_student_deletion_requires_confirmation_and_preserves_record(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $password = Str::random(20);
        $student = User::factory()->create(['password' => $password]);
        $url = '/admin/students/'.$student->id;

        $this->actingAs($admin)->delete($url)->assertSessionHasErrors('confirmed');
        $this->assertNotSoftDeleted($student);
        $this->delete($url, ['confirmed' => 'yes'])->assertRedirect('/admin/students');
        $this->assertSoftDeleted($student);
        $this->get('/admin/students')->assertOk()->assertDontSee($student->username);
        $this->get($url.'/edit')->assertNotFound();
        $this->post('/logout');
        $this->post('/login', ['username' => $student->username, 'password' => $password])->assertSessionHasErrors('username');
    }
}
