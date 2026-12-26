<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\IsolatedDatabase;
use Tests\TestCase;

class PlatformManagementTest extends TestCase
{
    use IsolatedDatabase;

    public function test_admin_publishes_private_study_resources_for_students(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $student = User::factory()->create();
        $this->actingAs($student)->get('/admin/resources')->assertForbidden();
        $this->actingAs($admin)->post('/admin/resources', [
            'unit' => 'php', 'title' => 'ملخص PHP', 'description' => 'ملف للمراجعة',
            'published' => 1, 'file' => UploadedFile::fake()->createWithContent('summary.txt', 'PHP notes'),
        ])->assertRedirect('/admin/resources');
        $resource = DB::table('study_resources')->first();
        Storage::disk('local')->assertExists($resource->path);
        $this->actingAs($student)->get('/subjects?unit=php')->assertOk()->assertSee('ملخص PHP')
            ->assertSee('/student/resources/'.$resource->id.'/download', false);
        $this->get('/student/resources/'.$resource->id.'/download')->assertDownload('summary.txt');
        DB::table('course_units')->where('slug', 'php')->update(['published' => false]);
        $this->get('/subjects')->assertDontSee('ملخص PHP');
        $this->get('/student/resources/'.$resource->id.'/download')->assertNotFound();
        DB::table('course_units')->where('slug', 'php')->update(['published' => true]);

        $this->actingAs($admin)->patch('/admin/resources/'.$resource->id, [
            'unit' => 'php', 'title' => 'ملخص PHP', 'description' => 'مخفي', 'published' => 0,
        ])->assertRedirect('/admin/resources');
        $this->actingAs($student)->get('/subjects')->assertDontSee('ملخص PHP');
        $this->get('/student/resources/'.$resource->id.'/download')->assertNotFound();
    }

    public function test_unit_and_lesson_filters_work_together(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $this->get('/admin/manage/lessons?unit=php')->assertOk()
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 2 && $rows->every(fn ($row) => $row->unit === 'php'));
        $this->get('/admin/topics?unit=php')->assertOk()
            ->assertSee('unit=php', false)
            ->assertViewHas('topics', fn ($topics) => $topics->total() === 28);
        $this->get('/admin/topics?unit=php&lesson=php-objects')->assertOk()
            ->assertViewHas('topics', fn ($topics) => $topics->total() === 12 && $topics->every(fn ($row) => $row->lesson_slug === 'php-objects'));
        $this->get('/admin/topics?unit=mysql&lesson=php-objects')->assertRedirect('/admin/topics?unit=mysql');
    }

    public function test_admin_tables_share_controls_and_topic_filters(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        foreach (['students', 'topics', 'manage/units', 'manage/lessons', 'manage/questions', 'manage/exams', 'results'] as $page) {
            $this->get('/admin/'.$page)->assertOk()->assertSee('admin-table')->assertSee('admin-tool');
        }
        $topic = DB::table('lesson_topics')->where('slug', 'variables')->first();
        $filter = ['q' => $topic->title, 'lesson' => $topic->lesson_slug];
        $this->get('/admin/topics?'.http_build_query($filter))->assertOk()
            ->assertSee($topic->title)->assertSee('aria-label="تعديل الموضوع"', false)
            ->assertSee('aria-label="حذف الموضوع"', false)
            ->assertViewHas('topics', fn ($rows) => $rows->every(fn ($row) => $row->lesson_slug === $topic->lesson_slug));
        $this->get('/admin/topics?q=missing-topic-456')->assertOk()->assertSee('لا توجد سجلات مطابقة.');
    }

    public function test_admin_catalog_publication_settings_and_access(): void
    {
        $student = User::factory()->create();
        $admin = User::factory()->create(['role' => User::ADMIN]);
        foreach (['manage/units', 'manage/lessons', 'manage/questions', 'manage/exams', 'settings', 'results'] as $page) {
            $this->actingAs($student)->get('/admin/'.$page)->assertForbidden();
            $this->actingAs($admin)->get('/admin/'.$page.'?new=1')->assertOk()->assertDontSee('قريبًا');
        }
        $this->post('/admin/manage/units', ['label' => 'مسار جديد', 'title' => 'وحدة تجريبية', 'summary' => 'وصف', 'position' => 4, 'published' => 1])->assertSessionHasNoErrors();
        $unit = DB::table('course_units')->where('position', 4)->value('slug');
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('course_lessons', 'minutes'));
        $this->get('/admin/manage/lessons?new=1')->assertOk()->assertDontSee('name="minutes"', false);
        $lesson = ['unit' => $unit, 'title' => 'درس تجريبي', 'summary' => 'ملخص', 'position' => 1];
        $this->post('/admin/manage/lessons', $lesson)->assertSessionHasNoErrors();
        $slug = DB::table('course_lessons')->where('unit', $unit)->value('slug');
        $this->actingAs($student)->get('/student/lessons/'.$slug)->assertNotFound();
        $this->actingAs($admin)->get('/admin/manage/lessons?edit='.$slug)->assertOk()->assertSee('درس تجريبي');
        $this->post('/admin/manage/lessons/'.$slug, $lesson + ['published' => 1])->assertSessionHasNoErrors();
        $this->put('/admin/settings', ['minutes' => 15, 'whatsapp' => '970599999999', 'notice' => 'إعلان تجريبي'])->assertSessionHasNoErrors();
        $this->actingAs($student)->get('/student/dashboard')->assertOk()->assertSee('إعلان تجريبي');
        $this->get('/student/lessons/'.$slug)->assertOk()->assertSee('درس تجريبي');
        $this->get('/student/exams')->assertOk()->assertSee('value="15" required disabled', false);
    }

    public function test_published_exam_is_graded_once_for_its_owner_and_reported(): void
    {
        $student = User::factory()->create();
        $admin = User::factory()->create(['role' => User::ADMIN]);
        $question = ['lesson' => 'php-first-page', 'prompt' => 'سؤال تجريبي', 'choices' => "أول\nثان", 'answer' => 2, 'explanation' => 'شرح خاص', 'level' => 'easy', 'published' => 1];
        $this->actingAs($admin)->post('/admin/manage/questions', $question)->assertSessionHasNoErrors();
        $this->get('/admin/manage/questions?edit='.DB::table('exam_questions')->max('id'))->assertOk()->assertSee('سؤال تجريبي');
        $exam = ['lesson' => 'php-first-page', 'title' => 'امتحان تجريبي', 'level' => 'mixed', 'amount' => 17, 'minutes' => 2, 'published' => 1];
        $this->post('/admin/manage/exams', $exam)->assertSessionHasNoErrors();
        $this->get('/admin/manage/exams?edit=1')->assertOk();
        $this->actingAs($student)->get('/student/exams')->assertSee('امتحان تجريبي')->assertDontSee('سؤال تجريبي');
        $attempt = $this->postJson('/student/exams/start', ['exam' => 1, 'amount' => 1])->assertOk()
            ->assertJsonCount(17, 'questions')->assertJsonMissingPath('questions.0.answer')->json();
        $data = ['id' => $attempt['id'], 'answers' => array_column(json_decode(DB::table('exam_attempts')->value('questions'), true), 'answer')];
        $this->actingAs(User::factory()->create())->postJson('/student/exams/submit', $data)->assertNotFound();
        $this->actingAs($student)->postJson('/student/exams/submit', $data)->assertOk()->assertJsonPath('correct', 17);
        $data['answers'] = array_fill(0, 17, null);
        $this->postJson('/student/exams/submit', $data)->assertJsonPath('correct', 17);
        $this->actingAs($admin)->get('/admin/results?exam=1')->assertOk()->assertSee($student->username)->assertSee('100%');
        $this->assertDatabaseCount('exam_attempts', 1);
    }

    public function test_practice_grades_shuffled_choices_by_their_original_values(): void
    {
        $this->actingAs(User::factory()->create());
        $bank = DB::table('exam_questions')->where('lesson', 'php-first-page')->get()->keyBy('prompt');
        $attempt = $this->postJson('/student/exams/start', [
            'unit' => 'php', 'lesson' => 'php-first-page', 'amount' => 10, 'level' => 'mixed',
        ])->assertOk()->json();
        $answers = [];
        foreach ($attempt['questions'] as $question) {
            $original = $bank[$question['prompt']];
            $choices = json_decode($original->choices, true);
            $this->assertEqualsCanonicalizing($choices, $question['choices']);
            $this->assertArrayNotHasKey('answer', $question);
            $answers[] = array_search($choices[$original->answer], $question['choices'], true);
        }
        $result = $this->postJson('/student/exams/submit', ['id' => $attempt['id'], 'answers' => $answers])
            ->assertOk()->assertJsonPath('correct', 10)->json();
        $this->assertSame(array_column($attempt['questions'], 'choices'), array_column($result['questions'], 'choices'));
    }

    public function test_practice_respects_deadline_and_hidden_lessons(): void
    {
        $data = ['unit' => 'mysql', 'lesson' => 'all', 'amount' => 5, 'level' => 'mixed', 'minutes' => 1];
        $this->actingAs(User::factory()->create())->postJson('/student/exams/start', $data)->assertOk();
        $this->travel(2)->minutes();
        $answers = array_column(json_decode(DB::table('exam_attempts')->value('questions'), true), 'answer');
        $this->postJson('/student/exams/submit', ['id' => 1, 'answers' => $answers])->assertOk()->assertJsonPath('correct', 0);
        DB::table('course_units')->where('slug', 'mysql')->update(['published' => false]);
        $this->postJson('/student/exams/start', $data)->assertNotFound();
        $this->get('/student/lessons/mysql-queries')->assertNotFound();
    }
}
