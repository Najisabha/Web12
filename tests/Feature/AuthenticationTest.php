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
        $this->get('/')->assertOk()->assertSee('WordPress');
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/admin/login')->assertOk();
        $this->get('/student/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/up')->assertOk();
    }

    public function test_student_registration_hashes_password_and_ignores_role_input(): void
    {
        $password = Str::random(24);
        $this->post('/register', [
            'name' => 'طالب تجريبي',
            'username' => 'Student_One',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'admin',
        ])->assertRedirect('/student/dashboard');

        $student = User::sole();
        $this->assertSame('student_one', $student->username);
        $this->assertSame(User::STUDENT, $student->role);
        $this->assertNotSame($password, $student->password);
        $this->assertTrue(Hash::check($password, $student->password));
        $this->assertAuthenticatedAs($student);
        $this->get('/student/dashboard')->assertOk()->assertSee($student->name);
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_duplicate_and_reserved_usernames_and_weak_passwords_are_rejected(): void
    {
        config(['admin.username' => 'reserved_admin']);
        User::factory()->create(['username' => 'taken']);
        $password = Str::random(24);

        foreach (['TAKEN', 'reserved_admin'] as $username) {
            $this->post('/register', [
                'name' => 'طالب',
                'username' => $username,
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertSessionHasErrors(['username' => 'اسم المستخدم غير متاح.']);
        }

        $this->post('/register', [
            'name' => 'طالب',
            'username' => 'available',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_student_login_is_role_specific_and_logout_rotates_csrf_token(): void
    {
        $password = Str::random(24);
        $student = User::factory()->create(['username' => 'normal_student', 'password' => $password]);
        $credentials = ['username' => $student->username, 'password' => $password];

        $this->post('/admin/login', $credentials)->assertSessionHasErrors('username');
        $this->post('/login', $credentials)->assertRedirect('/student/dashboard');
        $this->assertAuthenticatedAs($student);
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
                ->assertSessionHasErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
        }

        $this->post('/login', ['username' => $student->username, 'password' => $password])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_initialization_is_repeatable_and_admin_access_is_role_specific(): void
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
        $hash = $admin->password;
        $this->artisan('web12:admin')->assertSuccessful();
        $this->assertSame($hash, $admin->fresh()->password);

        $password = Str::random(20).'!bB8';
        config(['admin.password' => $password]);
        $this->artisan('web12:admin')->assertSuccessful();
        $this->assertTrue(Hash::check($password, $admin->fresh()->password));
        $this->assertDatabaseCount('users', 3);

        $credentials = ['username' => $admin->username, 'password' => $password];
        $this->post('/login', $credentials)->assertSessionHasErrors('username');
        $this->post('/admin/login', $credentials)->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk()->assertViewHas('studentCount', 2);
        $this->get('/student/dashboard')->assertForbidden();
    }
}