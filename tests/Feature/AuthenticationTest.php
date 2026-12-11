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
        $this->get('/')->assertOk()->assertSee('WordPress')->assertSee('مزايا المنصة')->assertDontSee('/register')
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

        User::factory()->create();
        User::factory()->create(['is_active' => false]);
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
        User::factory()->create()->delete();
        $this->get('/admin/dashboard')->assertOk()->assertViewHasAll([
            'studentCount' => 2,
            'activeStudentCount' => 1,
            'inactiveStudentCount' => 1,
        ])->assertSee('إدارة الطلاب')->assertSee('التقارير والإحصائيات');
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
        $inactive = User::factory()->create(['name' => 'اسم طالب غير نشط', 'username' => 'studentxone', 'is_active' => false]);
        $this->get('/admin/students?q=STUDENT_ONE')->assertOk()->assertSee('اسم الطالب المعدل')->assertDontSee('studentxone');
        $this->get('/admin/students?q='.urlencode('المعدل'))->assertOk()->assertSee('student_one')->assertDontSee('studentxone');
        $this->get('/admin/students?status=active')->assertOk()->assertSee('student_one')->assertDontSee('studentxone');
        $this->get('/admin/students?status=inactive')->assertOk()->assertSee('studentxone')
            ->assertSee($inactive->created_at->toDateString())->assertDontSee('student_one');
        $this->get('/admin/students?q=student_one&status=inactive')->assertOk()
            ->assertSee('لا يوجد طلاب مطابقون لمعايير البحث.');
        User::factory()->count(15)->create(['name' => 'اسم إضافي', 'is_active' => false]);
        $this->get('/admin/students?q='.urlencode('اسم').'&status=inactive')->assertOk()
            ->assertSee('status=inactive&amp;page=2', false);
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
        $guardKey = auth()->guard('web')->getName();
        $this->withSession([$guardKey => $student->id, 'student_session_version' => $student->session_version])
            ->get('/student/dashboard')->assertRedirect('/login');
        $this->assertGuest();
        $this->post('/login', ['username' => $student->username, 'password' => $password])->assertSessionHasErrors('username');
    }

    public function test_learning_library_supports_search_and_publishes_all_textbook_units(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->get('/student/dashboard')->assertOk()->assertSee('مسارات التعلّم');
        $this->get('/student/lessons?q='.urlencode('أنواع المصفوفات'))->assertOk()
            ->assertSee('أساسيات لغة PHP')->assertDontSee('توظيف البرمجة كائنية التوجه');
        $this->get('/student/lessons?unit=php')->assertOk()
            ->assertSee('أساسيات لغة PHP')->assertSee('توظيف البرمجة كائنية التوجه')
            ->assertSeeInOrder(['أساسيات لغة PHP', 'لغة PHP (Hypertext PreProcesser)', 'الأسئلة', 'توظيف البرمجة كائنية التوجه', 'البرمجة الكينونيّة'])
            ->assertSee('/student/lessons/php-first-page/topics/variables', false)
            ->assertSee('/student/lessons/php-objects/topics/constructor', false)
            ->assertDontSee('المتغيرات والثوابت والعمليات');
        $this->get('/student/lessons?unit=mysql')->assertOk()
            ->assertSee('ربط PHP بقاعدة البيانات')->assertDontSee('قائمة التنقل');
        $this->get('/student/lessons?unit=php&q=WordPress')->assertOk()->assertSee('لا توجد دروس مطابقة');

        $curriculum = app(\App\Learning\Curriculum::class);
        $lessons = $curriculum->lessons($curriculum->units());
        $this->assertCount(12, $lessons);
        $this->assertCount(2, $curriculum->units()['php']['lessons']);

        foreach ($lessons as $slug => $lesson) {
            $this->get('/student/lessons/'.$slug)->assertOk()
                ->assertSee($lesson['title'])->assertSee('اختبر فهمك')->assertSee('#page='.
                    ($lesson['pages'][0] + $curriculum::TEXTBOOK_PAGE_OFFSET), false);
        }

        foreach ($lessons['php-first-page']['topics'] as $anchor => $topic) {
            $this->get('/student/lessons/php-first-page/topics/'.$anchor)->assertOk()
                ->assertSee('id="'.$anchor.'-heading"', false)->assertSee($topic['title']);
        }
        $this->assertCount(16, $lessons['php-first-page']['topics']);
        $this->get('/student/lessons/php-objects')->assertOk()
            ->assertSee('الهدّام (Destructor)')->assertSee('التغليف Encapsulation')->assertSee('مشروع الوحدة');
        $this->get('/student/lessons/php-forms')->assertRedirect('/student/lessons/php-first-page/topics/forms');
        $this->get('/student/lessons/php-objects/topics/oop-concept')->assertOk()
            ->assertDontSee('id="class-object-heading"', false);
        $this->get('/student/lessons/php-objects/topics/forms')->assertNotFound();
        $this->get('/student/lessons/php-first-page/topics/about')->assertOk()
            ->assertSee('الموضوع 1 من 16')
            ->assertSee('توقّع النتيجة ثم اكشفها')
            ->assertSeeInOrder(['من مميّزات لغة (PHP)', 'من وظائف لغة (PHP)'])
            ->assertSee('أين تُنفّذ أوامر PHP عندما تفتح صفحة من موقع؟')
            ->assertSee('data-topic-check', false);
        $this->assertSame(28, \App\Models\LessonTopic::whereNotNull('knowledge_check')->count());
        $this->assertSame(28, \App\Models\LessonTopic::whereNotNull('walkthrough')->count());
        $this->get('/student/lessons/php-first-page/example')->assertDownload('first-page.php');
        $this->get('/student/textbook')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get('/student/lessons/missing')->assertNotFound();
    }

    public function test_lesson_completion_is_idempotent_and_private_to_each_student(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $page = '/student/lessons/php-first-page';

        $this->actingAs($first)->post($page.'/progress', ['completed' => 1])
            ->assertRedirect($page.'#lesson-progress');
        $this->post($page.'/progress', ['completed' => 1])->assertRedirect();
        $this->post('/student/lessons/missing/progress', ['completed' => 1])->assertNotFound();
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->get($page)->assertSee('إلغاء إكمال الدرس');
        $this->get('/student/dashboard')->assertDontSee('أساسيات لغة PHP');

        $this->actingAs($second)->get($page)->assertSee('سجّل الدرس كمكتمل');
        $this->post($page.'/progress', ['completed' => 0])->assertRedirect();
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->actingAs($first)->post($page.'/progress', ['completed' => 0])->assertRedirect();
        $this->assertDatabaseCount('lesson_progress', 0);
    }

    public function test_learning_content_and_progress_require_an_active_student(): void
    {
        $lesson = '/student/lessons/php-first-page';
        $this->get('/student/lessons')->assertRedirect('/login');
        $this->get($lesson.'/example')->assertRedirect('/login');
        $this->get('/student/textbook')->assertRedirect('/login');
        $this->post($lesson.'/progress', ['completed' => 1])->assertRedirect('/login');

        $this->actingAs(User::factory()->create(['role' => User::ADMIN]))
            ->get($lesson)->assertForbidden();
        $this->get('/student/textbook')->assertForbidden();
        $this->post($lesson.'/progress', ['completed' => 1])->assertForbidden();

        $this->actingAs(User::factory()->create(['is_active' => false]))
            ->get('/student/lessons')->assertRedirect('/login');
        $this->assertDatabaseCount('lesson_progress', 0);
    }

    public function test_admin_manages_topics_and_students_read_only_the_saved_content(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $student = User::factory()->create();
        $payload = [
            'lesson_slug' => 'php-first-page', 'position' => 25, 'page' => 15,
            'title' => 'موضوع مضاف', 'body' => 'شرح تجريبي مستقل',
        ];

        $this->actingAs($student)->post('/admin/topics', $payload)->assertForbidden();
        $this->actingAs($admin)->get('/admin/topics/create')->assertOk();
        $this->post('/admin/topics', $payload)->assertRedirect('/admin/topics');
        $topic = \App\Models\LessonTopic::where('title', 'موضوع مضاف')->sole();
        $adminUrl = '/admin/topics/'.$topic->id;
        $studentUrl = '/student/lessons/php-first-page/topics/'.$topic->slug;
        $this->get($adminUrl.'/edit')->assertOk()->assertSee('شرح تجريبي مستقل');
        $this->patch($adminUrl, $payload + ['check_prompt' => 'سؤال دون خيارات؟'])
            ->assertSessionHasErrors('check_choice_1');
        $this->patch($adminUrl, array_replace($payload, [
            'body' => 'شرح بعد التعديل',
            'takeaway' => 'الفكرة المختصرة',
            'check_prompt' => 'أي خيار صحيح؟',
            'check_choice_1' => 'الخيار أ',
            'check_choice_2' => 'الخيار ب',
            'check_choice_3' => 'الخيار ج',
            'check_answer' => '2',
            'check_explanation' => 'شرح الإجابة',
            'walkthrough' => [
                ['heading' => 'عنوان من الكتاب', 'explanation' => 'شرح مبسط',
                    'prompt' => 'جرّب الآن', 'answer' => 'إجابة التدريب'],
                ['heading' => null, 'explanation' => null],
            ],
        ]))->assertRedirect('/admin/topics');
        $this->assertSame(1, $topic->fresh()->knowledge_check['answer']);
        $this->actingAs($student)->get($studentUrl)->assertOk()
            ->assertSee('شرح بعد التعديل')->assertSee('الفكرة المختصرة')
            ->assertSee('أي خيار صحيح؟')->assertSee('جرّب الآن')->assertSee('إجابة التدريب')->assertDontSee('شرح تجريبي مستقل');
        $this->delete($adminUrl, ['confirmed' => 'yes'])->assertForbidden();
        $this->actingAs($admin)->delete($adminUrl, ['confirmed' => 'yes'])->assertRedirect('/admin/topics');
        $this->assertSoftDeleted($topic);
        $this->actingAs($student)->get($studentUrl)->assertNotFound();
    }
}
