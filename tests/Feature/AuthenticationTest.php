<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\IsolatedDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use IsolatedDatabase;

    public function test_student_updates_own_account_and_password(): void
    {
        $student = User::factory()->create(['password' => 'old-password-123']);
        $other = User::factory()->create(['username' => 'taken_name']);
        $this->get('/student/account')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]))->get('/student/account')->assertForbidden();

        $this->actingAs($student)->get('/student/account')->assertOk()->assertSee('إعدادات الحساب');
        $this->patch('/student/account', [
            'name' => 'اسم جديد', 'username' => 'new_name', 'password_current' => 'wrong-password',
        ])->assertSessionHasErrors('password_current');
        $this->patch('/student/account', [
            'name' => 'اسم جديد', 'username' => $other->username, 'password_current' => 'old-password-123',
        ])->assertSessionHasErrors('username');
        $this->patch('/student/account', [
            'name' => 'اسم جديد', 'username' => 'NEW_NAME', 'password_current' => 'old-password-123',
            'role' => User::ADMIN, 'is_active' => 0,
        ])->assertRedirect('/student/account');
        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'اسم جديد', 'username' => 'new_name', 'role' => User::STUDENT, 'is_active' => 1]);

        $this->patch('/student/account/password', [
            'current_password' => 'wrong-password', 'password' => 'new-password-123', 'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('current_password');
        $this->patch('/student/account/password', [
            'current_password' => 'old-password-123', 'password' => 'new-password-123', 'password_confirmation' => 'new-password-123',
        ])->assertRedirect('/student/account');
        $this->assertTrue(Hash::check('new-password-123', $student->fresh()->password));
        $this->get('/student/dashboard')->assertOk();
        $this->post('/logout');
        $this->post('/login', ['username' => 'new_name', 'password' => 'old-password-123'])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => 'new_name', 'password' => 'new-password-123'])->assertRedirect('/student/dashboard');
    }

    public function test_public_pages_and_guest_redirects(): void
    {
        $this->get('/')->assertOk()->assertSee('WordPress')->assertSee('مزايا المنصة')->assertDontSee('/register')
            ->assertDontSee('/admin/login');
        $this->get('/login')->assertOk()->assertSee('تسجيل الدخول');
        $this->get('/subjects')->assertOk()->assertSee('الموارد الدراسية')->assertSee('سجّل الدخول للاطلاع');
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
        ])->assertSee('لوحة الإدارة')->assertSee('الدفعات المسجلة')->assertSee('المحتوى التعليمي');
        $this->get('/student/dashboard')->assertForbidden();
    }

    public function test_admin_can_create_edit_and_search_for_students(): void
    {
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $password = Str::random(20);
        $input = [
            'name' => 'طالبة تجريبية',
            'username' => 'Student_One',
            'email' => 'student.one@example.test',
            'password' => $password,
            'password_confirmation' => $password,
            'is_active' => 0,
            'role' => User::ADMIN,
        ];

        $this->actingAs($admin)->get('/admin/students/create')->assertOk();
        $this->post('/admin/students', $input)->assertRedirect('/admin/students');
        $student = User::where('role', User::STUDENT)->sole();
        $this->get('/admin/students')->assertSee('/admin/notifications?recipient='.$student->id, false);
        $this->assertSame('student_one', $student->username);
        $this->assertSame('student.one@example.test', $student->email);
        $this->assertFalse($student->is_active);
        $this->assertNotSame($password, $student->password);
        $this->assertTrue(Hash::check($password, $student->password));

        $this->post('/admin/students', array_replace($input, ['username' => 'STUDENT_ONE']))
            ->assertSessionHasErrors(['username' => 'اسم المستخدم غير متاح.']);
        $this->post('/admin/students', array_replace($input, ['username' => 'available', 'password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
        $this->post('/admin/students', array_replace($input, ['username' => 'available', 'is_active' => 3]))
            ->assertSessionHasErrors('is_active');
        $this->post('/admin/students', array_replace($input, ['username' => 'available']))
            ->assertSessionHasErrors('email');

        $this->get('/admin/students/'.$student->id.'/edit')->assertOk()
            ->assertSee('student.one@example.test')->assertSee('تاريخ التسجيل')
            ->assertSee('إجمالي المدفوع')->assertSee('رسالة شخصية')->assertDontSee($student->password);
        $this->patch('/admin/students/'.$student->id, [
            'name' => 'اسم الطالب المعدل', 'username' => 'student_one', 'email' => 'updated@example.test', 'is_active' => 1,
            'role' => User::ADMIN, 'password' => 'should-not-change',
        ])->assertRedirect('/admin/students');

        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'اسم الطالب المعدل', 'email' => 'updated@example.test', 'is_active' => true, 'role' => User::STUDENT]);
        $this->assertSame($student->password, $student->fresh()->password);
        $inactive = User::factory()->create(['name' => 'اسم طالب غير نشط', 'username' => 'studentxone', 'is_active' => false]);
        $this->get('/admin/students?q=STUDENT_ONE')->assertOk()->assertSee('اسم الطالب المعدل')->assertDontSee('studentxone');
        $this->get('/admin/students?q='.urlencode('المعدل'))->assertOk()->assertSee('student_one')->assertDontSee('studentxone');
        $this->get('/admin/students?status=active')->assertOk()->assertSee('student_one')->assertDontSee('studentxone');
        $this->get('/admin/students?status=inactive')->assertOk()->assertSee('studentxone')
            ->assertSee('دون انتهاء')->assertDontSee('student_one');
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
        $this->actingAs($student)->get('/student/dashboard')->assertOk()
            ->assertSee('التقدم حسب الوحدة')->assertSee('/student/lessons', false)
            ->assertSee('/subjects', false);
        $this->get('/subjects')->assertOk()->assertSee('الموارد الدراسية')->assertSee('لا توجد موارد منشورة');
        $this->get('/student/lessons')->assertOk()->assertSee('مكتبة الدروس')
            ->assertSee('/student/lessons/php-first-page', false);
        $this->get('/student/lessons?q='.urlencode('أنواع المصفوفات'))->assertOk()
            ->assertSee('أساسيات لغة PHP')->assertDontSee('توظيف البرمجة كائنية التوجه');
        $this->get('/student/lessons?unit=php')->assertOk()
            ->assertSee('أساسيات لغة PHP')->assertSee('توظيف البرمجة كائنية التوجه')
            ->assertSeeInOrder(['أساسيات لغة PHP', 'لغة PHP (Hypertext PreProcesser)', 'الأسئلة', 'توظيف البرمجة كائنية التوجه', 'البرمجة الكينونيّة'])
            ->assertSee('/student/lessons/php-first-page/topics/variables', false)
            ->assertSee('/student/lessons/php-objects/topics/constructor', false)
            ->assertDontSee('المتغيرات والثوابت والعمليات');
        $this->get('/student/lessons?unit=mysql')->assertOk()
            ->assertSee('إنشاء وإدارة قواعد البيانات')->assertDontSee('قائمة التنقل');
        $this->get('/student/lessons?unit=php&q=WordPress')->assertOk()->assertSee('لا توجد دروس مطابقة');

        $curriculum = app(\App\Learning\Curriculum::class);
        $lessons = $curriculum->lessons($curriculum->units());
        $this->assertCount(8, $lessons);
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

    public function test_numbered_textbook_examples_are_shown_under_their_subjects(): void
    {
        $image = '/student/textbook/examples/php-first-page-4-27';
        $this->get($image)->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->get('/student/lessons/php-first-page/topics/forms')->assertOk()
            ->assertSee('aria-label="registration.html"><code data-example-code>&lt;!DOCTYPE html&gt;', false)
            ->assertSee('aria-label="data.php"><code data-example-code>&lt;?php', false)
            ->assertSeeInOrder(['aria-label="registration.html"', 'السطر 8 يكتب في الخاصيّة action', 'ثانيًا- إنشاء ملفّ جديد', 'aria-label="data.php"', 'ثالثًا- أفتح صفحة التسجيل'], false)
            ->assertDontSee($image, false)
            ->assertDontSee('/student/textbook/examples/php-first-page-4-28', false)
            ->assertSee('/student/textbook#page=32', false);
        $this->get('/student/lessons/php-first-page/topics/variables')->assertOk()
            ->assertDontSee('registration.html');
        $this->get('/student/lessons/php-first-page/topics/includes')->assertOk()
            ->assertSeeInOrder([
                'id="textbook-activities"', 'نشاط 5 من الكتاب', '1- أفتح الفيجوال ستوديو كود',
                'aria-label="menu.php"', '2- أنشئ ملفًّا جديدًا باسم main.php', 'aria-label="main.php"',
                '3- أستخدم الدالّة require', '4- أستخدم الدالّة include', 'aria-label="تجربة include مع ملف غائب"',
                'I have a .', '5- أستخدم الدالّة require', 'نشاط 6 من الكتاب',
            ], false)
            ->assertSee('aria-label="menu.php"><code data-example-code>&lt;?php', false)
            ->assertSee('aria-label="main.php"><code data-example-code>&lt;!DOCTYPE html&gt;', false)
            ->assertDontSee('/student/textbook/examples/php-first-page-5-16', false)
            ->assertDontSee('/student/textbook/examples/php-first-page-5-17', false)
            ->assertDontSee('__DIR__')
            ->assertSee('/student/textbook#page=21', false)
            ->assertSee('/student/textbook#page=22', false)
            ->assertDontSee('/student/textbook/examples/php-first-page-6-18', false);
        $this->get('/student/lessons/php-objects/topics/destructor')->assertOk()
            ->assertSee('echo "finish";')
            ->assertSee('/student/textbook#page=57', false)
            ->assertDontSee('/student/textbook/examples/php-objects-5-52', false);
        $this->get('/student/lessons/mysql-lab-schema')->assertRedirect('/student/lessons/mysql-queries/topics/sql-create-table');
        $this->get('/student/lessons/mysql-queries/topics/sql-constraints')->assertOk()
            ->assertSee('CONSTRAINT PK_Person PRIMARY KEY (P_Id, LastName)')
            ->assertSee('/student/textbook/examples/mysql-persons-erd-99', false)
            ->assertDontSee('/student/textbook/examples/mysql-lab-schema-2-99', false);
        $this->get('/student/lessons/mysql-queries/topics/sql-update')->assertOk()
            ->assertSeeInOrder(['مثال 7 من الكتاب', 'WHERE SID = 3;']);
        $this->get('/student/lessons/mysql-queries/topics/sql-delete')->assertOk()
            ->assertSeeInOrder(['مثال 8 من الكتاب', 'WHERE SID = 7;']);
        $this->get('/student/lessons/wordpress-site-design')->assertRedirect('/student/lessons/wordpress-install/topics/wp-themes');
        $this->get('/student/lessons/wordpress-install/topics/wp-menus')->assertOk()
            ->assertSee('مثال 3 من الكتاب')
            ->assertSee('/student/textbook/examples/wordpress-site-design-3-249', false);
        $this->get('/student/lessons/wordpress-install/topics/wp-nested-menus')->assertOk()
            ->assertSee('مثال 4 من الكتاب')
            ->assertSee('/student/textbook/examples/wordpress-site-design-4-252', false);
        $this->get($image)->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get('/student/textbook/examples/missing-example')->assertNotFound();
    }

    public function test_wordpress_unit_exposes_three_ordered_lessons_and_their_topics(): void
    {
        $this->actingAs(User::factory()->create());
        $lessons = app(\App\Learning\Curriculum::class)->units()['wordpress']['lessons'];
        $this->assertSame(['web-hosting', 'publish-site', 'wordpress-install'], array_keys($lessons));
        $this->assertSame([11, 4, 22], array_values(array_map(fn ($lesson) => count($lesson['topics']), $lessons)));

        foreach ($lessons as $slug => $lesson) {
            foreach ($lesson['topics'] as $topic => $data) {
                $this->get(route('student.lessons.topic', [$slug, $topic]))->assertOk()
                    ->assertSee($data['title'])
                    ->assertSee('id="'.$topic.'-heading"', false);
            }
        }

        $this->get('/student/lessons?unit=wordpress&q=FileZilla')->assertOk()
            ->assertSee('/student/lessons/publish-site/topics/publish-filezilla', false);
        $this->get('/student/lessons/wordpress-editorial')->assertRedirect('/student/lessons/wordpress-install/topics/wp-settings');
        $this->get('/student/lessons/wordpress-site-design/example')->assertDownload('site-menu-plan.txt');
        $this->get('/student/lessons/wordpress-install')->assertOk()
            ->assertSeeInOrder(['wp-web-development', 'wp-menu-bar', 'wp-menu-edit', 'wp-questions', 'wp-unit-questions'])
            ->assertSee('جدول العمل الكامل')
            ->assertSee('/student/textbook#page=215', false);
        $this->get('/student/lessons/publish-site/topics/publish-cpanel-edit')->assertOk()
            ->assertSeeInOrder(['استبدال الملفّ الرئيسيّ', 'data-example-code', 'ثمّ رفع الملفّ إلى الموقع', 'عرض الملفّ الجديد'], false);
        $this->get('/student/lessons/wordpress-install/topics/wp-wordpress')->assertOk()
            ->assertSeeInOrder(['صفحة 214', 'يتمّ الحصول على إعدادات الاتصال', 'صفحة 215', 'رفع الملفّات إلى خادم الاستضافة']);
        $this->get('/student/lessons/wordpress-install/topics/wp-settings')->assertOk()
            ->assertSee('textbook-reference-table')
            ->assertSeeInOrder(['الإعدادات العامّة', 'إعدادات الكتابة', 'إعدادات القراءة', 'إعدادات المناقشة', 'إعدادات الوسائط', 'إعدادات الروابط الدائمة']);
        $this->get('/student/lessons/wordpress-install/topics/wp-unit-questions')->assertOk()
            ->assertSee('data-self-check', false)
            ->assertSeeInOrder(['السؤال العاشر', 'دراسة حالة من الكتاب', 'مشروع الوحدة', 'نموذج التقويم الذاتي']);
    }

    public function test_mysql_unit_exposes_three_ordered_lessons_and_their_topics(): void
    {
        $this->actingAs(User::factory()->create());
        $curriculum = app(\App\Learning\Curriculum::class);
        $lessons = $curriculum->units()['mysql']['lessons'];
        $this->assertSame(['database-model', 'mysql-queries', 'interactive-school-project'], array_keys($lessons));

        foreach ($lessons as $lesson => $definition) {
            $this->assertNotEmpty($definition['topics']);
            foreach (array_keys($definition['topics']) as $topic) {
                $this->get(route('student.lessons.topic', [$lesson, $topic]))->assertOk();
            }
        }

        $this->get('/student/lessons/php-mysql-link')->assertRedirect('/student/lessons/mysql-queries/topics/sql-connection');
        $this->get('/student/lessons/mysql-queries/topics/sql-data-types')->assertOk()
            ->assertSee('class="textbook-data-type">VARCHAR(n)', false);
        $this->get('/student/lessons/mysql-queries/topics/sql-join')->assertOk()
            ->assertSeeInOrder(['نشاط 6 من الكتاب', 'Courses', 'رخصة قيادة الحاسوب', 'تعديل سعر دورة']);
        $this->get('/student/lessons/interactive-school-project/topics/site-unit-questions')->assertOk()
            ->assertSeeInOrder(['السؤال الأوّل', 'د- فيجوال ستوديو كود.', 'تحقّق من إجاباتك', 'السؤال الثاني']);
    }

    public function test_php_and_oop_activities_preserve_the_book_order(): void
    {
        $this->actingAs(User::factory()->create());
        $curriculum = app(\App\Learning\Curriculum::class);
        $expected = ['php-first-page' => 26, 'php-objects' => 7];

        foreach ($curriculum->units()['php']['lessons'] as $lesson => $definition) {
            $numbers = [];
            foreach (array_keys($definition['topics']) as $topic) {
                $activities = $curriculum->textbookActivities($lesson, $topic);
                if ($activities) {
                    $numbers = [...$numbers, ...array_keys($activities)];
                    $this->get(route('student.lessons.topic', [$lesson, $topic]))->assertOk()
                        ->assertSeeInOrder(array_map(fn ($number) => "نشاط {$number} من الكتاب", array_keys($activities)));
                }
            }
            sort($numbers);
            $this->assertSame(range(1, $expected[$lesson]), $numbers);
        }

        $this->get('/student/lessons/php-first-page/topics/variables')->assertOk()
            ->assertSeeInOrder(['نشاط 7 من الكتاب', 'أصنّف أسماء المتغيّرات الآتية', '1first_student']);
        $this->get('/student/lessons/php-objects/topics/project-structure')->assertOk()
            ->assertDontSee('__DIR__')
            ->assertSeeInOrder(['aria-label="index.php"', 'استدعاء ملفَّي header', 'ثالثًا- عمل مجلّد', 'رابعًا- أكتب في الملفّين', 'aria-label="header.php"', 'aria-label="footer.php"', 'خامسًا- اختبار المشروع'], false);
    }

    public function test_all_php_and_oop_topics_explain_their_syntax(): void
    {
        $this->actingAs(User::factory()->create());
        $curriculum = app(\App\Learning\Curriculum::class);

        foreach ($curriculum->units()['php']['lessons'] as $lesson => $definition) {
            foreach (array_keys($definition['topics']) as $topic) {
                $this->get(route('student.lessons.topic', [$lesson, $topic]))->assertOk()
                    ->assertSee('id="topic-syntax"', false)
                    ->assertSeeInOrder(['ماذا يعني كل جزء؟', 'لماذا نكتبها هكذا؟', 'مثال قصير']);
            }
        }

        $this->get('/student/lessons/php-first-page/topics/constants')->assertOk()
            ->assertSeeInOrder(['define(name, value);', 'case_insensitive', 'MAX_SCORE']);
        $this->get('/student/lessons/php-objects/topics/inheritance')->assertOk()
            ->assertSee('parent::__construct($name)');
    }

    public function test_php_textbook_tables_are_rendered_under_their_lesson_and_topic(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/student/lessons/php-first-page/topics/types')->assertOk()
            ->assertSeeInOrder(array_map(
                fn (string $type) => '<bdi class="textbook-data-type">'.$type.'</bdi>',
                ['String', 'Integer', 'Float / Double', 'Boolean', 'Array', 'Object', 'NULL', 'Resource'],
            ), false)
            ->assertSee('/student/textbook#page=23', false);
        $this->get('/student/lessons/php-first-page/topics/operators')->assertOk()
            ->assertSeeInOrder(['العمليات الحسابية', 'عمليات تعيين القيم والإحالة', 'عمليات المقارنة', 'عمليات الزيادة أو النقصان', 'العمليات النصية']);
        $this->get('/student/lessons/php-first-page/topics/conditions')->assertOk()->assertSee('العمليات المنطقية');
        $this->get('/student/lessons/php-first-page/topics/loops')->assertOk()->assertSee('جداول الكتاب');
        $this->get('/student/lessons/php-first-page/topics/variables')->assertOk()->assertSee('1first_student');
        $this->get('/student/lessons/php-first-page')->assertOk()
            ->assertSeeInOrder(['php-first-page-plan-6', 'php-first-page-plan-7', 'php-first-page-plan-8', 'php-first-page-plan-9']);
        $this->get('/student/lessons/php-objects')->assertOk()
            ->assertSeeInOrder(['php-objects-plan-44', 'php-objects-plan-45', 'php-objects-plan-46']);
        $this->get('/student/lessons/php-objects/topics/oop-review')->assertOk()->assertSee('Ebook#');
        $this->get('/student/lessons/php-objects/topics/unit-project')->assertOk()->assertSee('نموذج التقويم الذاتي');
        $this->get('/student/textbook/examples/php-objects-plan-46')->assertOk()->assertHeader('Content-Type', 'image/webp');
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
        $this->get('/student/dashboard')->assertOk()
            ->assertDontSee('أساسيات لغة PHP')
            ->assertSee('الأقسام المكتملة')
            ->assertSee('16 من 28')
            ->assertSee('max="28" value="16" aria-labelledby="php-progress-label"', false)
            ->assertSee('max="60" value="0" aria-labelledby="mysql-progress-label"', false)
            ->assertSee('max="37" value="0" aria-labelledby="wordpress-progress-label"', false);

        $this->actingAs($second)->get($page)->assertSee('سجّل الدرس كمكتمل');
        $this->post($page.'/progress', ['completed' => 0])->assertRedirect();
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->actingAs($first)->post($page.'/progress', ['completed' => 0])->assertRedirect();
        $this->assertDatabaseCount('lesson_progress', 0);
        $this->get('/student/dashboard')->assertOk()
            ->assertSee('max="28" value="0" aria-labelledby="php-progress-label"', false);
    }

    public function test_exam_bank_provides_training_questions_for_every_student_lesson(): void
    {
        $this->actingAs(User::factory()->create())->get('/student/dashboard')
            ->assertSee('بنك الامتحانات')->assertSee('/student/exams', false);
        $bank = $this->get('/student/exams')->assertOk()->assertSee('سجل المحاولات')->viewData('bank');
        $this->assertSame(['php', 'mysql', 'wordpress'], array_keys($bank));
        foreach ($bank as $unit) {
            foreach ($unit['lessons'] as $lesson) {
                $this->assertGreaterThanOrEqual(5, count($lesson['levels']));
                $this->assertEqualsCanonicalizing(['easy', 'medium', 'hard'], array_unique($lesson['levels']));
            }
        }
        foreach (\Illuminate\Support\Facades\DB::table('exam_questions')->get() as $item) {
            $this->assertArrayHasKey($item->answer, json_decode($item->choices, true));
            $this->assertNotEmpty($item->explanation);
        }
    }

    public function test_learning_content_and_progress_require_an_active_student(): void
    {
        $lesson = '/student/lessons/php-first-page';
        $this->get('/student/lessons')->assertRedirect('/login');
        $this->get('/student/exams')->assertRedirect('/login');
        $this->get($lesson.'/example')->assertRedirect('/login');
        $this->get('/student/textbook')->assertRedirect('/login');
        $this->post($lesson.'/progress', ['completed' => 1])->assertRedirect('/login');

        $this->actingAs(User::factory()->create(['role' => User::ADMIN]))
            ->get($lesson)->assertForbidden();
        $this->get('/student/textbook')->assertForbidden();
        $this->get('/student/exams')->assertForbidden();
        $this->post($lesson.'/progress', ['completed' => 1])->assertForbidden();

        $this->actingAs(User::factory()->create(['is_active' => false]))
            ->get('/student/exams')->assertRedirect('/login');
        $this->get('/student/lessons')->assertRedirect('/login');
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
