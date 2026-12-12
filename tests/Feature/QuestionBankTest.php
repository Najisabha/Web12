<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as Writer;
use Tests\IsolatedDatabase;
use Tests\TestCase;

class QuestionBankTest extends TestCase
{
    use IsolatedDatabase;

    private const URL = '/admin/manage/questions';

    public function test_bank_controls(): void
    {
        $this->get(self::URL.'/export')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => User::STUDENT]));
        $this->delete(self::URL.'/all', ['confirmed' => 'yes'])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $q = DB::table('exam_questions')->first();
        $unit = DB::table('course_lessons')->where('slug', $q->lesson)->value('unit');
        $this->get(self::URL)->assertDontSee('نزّل القالب وراجع')->assertDontSee('ملف XLSX حتى')->assertOk()->assertSee('حذف الكل')->assertSee('تنزيل قالب');
        $this->get(self::URL."?unit=$unit&lesson=$q->lesson&level=$q->level")
            ->assertViewHas('rows', fn ($rows) => $rows->isNotEmpty() && $rows->every(fn ($r) => $r->lesson === $q->lesson && $r->level === $q->level));
        $this->delete(self::URL.'/all')->assertSessionHasErrors('confirmed');
        $this->delete(self::URL.'/'.$q->id, ['confirmed' => 'yes'])->assertRedirect();
        $this->assertDatabaseMissing('exam_questions', ['id' => $q->id]);
    }

    public function test_filled_template_imports_hidden_question_and_keeps_code_as_text(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $file = UploadedFile::fake()->createWithContent('template.xlsx', $this->get(self::URL.'/template')->streamedContent());
        $book = (new Xlsx)->load($file->getRealPath());
        $guide = $book->getSheet(1);
        $sheet = $book->getSheet(0);
        $sheet->fromArray([$guide->getCell('A2')->getValue(), $guide->getCell('C2')->getValue(), 'صعب', 'اختبار القالب', '0', '1'], null, 'A2', true);
        $sheet->fromArray([1, 'شرح الإجابة'], null, 'M2');
        (new Writer($book))->setPreCalculateFormulas(false)->save($file->getRealPath());
        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_questions', ['prompt' => 'اختبار القالب', 'choices' => '["0","1"]', 'level' => 'hard', 'published' => false, 'answer' => 0]);
    }

    public function test_import_accepts_legacy_index_column(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $file = UploadedFile::fake()->createWithContent('bank.xlsx', $this->get(self::URL.'/template')->streamedContent());
        $book = (new Xlsx)->load($file->getRealPath());
        $sheet = $book->getSheet(0);
        $headers = array_merge(['index'], [
            'الوحدة', 'الدرس', 'مستوى الصعوبة', 'السؤال', 'خيار 1', 'خيار 2',
            'خيار 3', 'خيار 4', 'خيار 5', 'خيار 6', 'خيار 7', 'خيار 8',
            'رقم الإجابة الصحيحة', 'التفسير', 'المصدر', 'الحالة',
        ]);
        $sheet->fromArray($headers, null, 'A1');

        $guide = $book->getSheet(1);
        $row = [0, $guide->getCell('A2')->getValue(), $guide->getCell('C2')->getValue(), 'صعب',
            'سؤال من الملف المرفق', 'أ', 'ب', null, null, null, null, null, null,
            1, 'التفسير', 'المصدر', 'منشور'];
        $sheet->fromArray($row, null, 'A2');
        (new Writer($book))->setPreCalculateFormulas(false)->save($file->getRealPath());

        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_questions', [
            'prompt' => 'سؤال من الملف المرفق',
            'choices' => json_encode(['أ', 'ب'], JSON_THROW_ON_ERROR),
            'answer' => 0,
            'published' => true,
        ]);
    }

    public function test_chunked_import_exceeds_both_previous_limits(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        Storage::fake('local');
        $file = UploadedFile::fake()->createWithContent('bank.xlsx', $this->get(self::URL.'/template')->streamedContent());
        $book = (new Xlsx)->load($file->getRealPath());
        $guide = $book->getSheet(1);
        $row = [$guide->getCell('A2')->getValue(), $guide->getCell('C2')->getValue(), 'سهل', 'سؤال', 'أ', 'ب', null, null, null, null, null, null, 1, 'شرح'];
        for ($i = 2; $i <= 2002; $i++) {
            $row[13] = base64_encode(random_bytes(2700));
            $book->getSheet(0)->fromArray($row, null, "A$i");
        }
        (new Writer($book))->setPreCalculateFormulas(false)->save($file->getRealPath());
        $this->assertGreaterThan(5242880, strlen(file_get_contents($file->getRealPath())));
        $before = DB::table('exam_questions')->count();
        $chunks = str_split(file_get_contents($file->getRealPath()), 4194304);
        $upload = (string) Str::uuid();
        foreach ($chunks as $index => $chunk) {
            $response = $this->post(self::URL.'/import', [
                'upload' => $upload, 'offset' => $index * 4194304, 'last' => (int) ($index === array_key_last($chunks)),
                'workbook' => UploadedFile::fake()->createWithContent('bank.xlsx', $chunk),
            ]);
            $response->assertSuccessful();
        }
        $this->assertDatabaseCount('exam_questions', $before + 2001);
    }

    public function test_php_operators_and_alternate_lesson_names_import_as_text(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $file = UploadedFile::fake()->createWithContent('bank.xlsx', $this->get(self::URL.'/template')->streamedContent());
        $book = (new Xlsx)->load($file->getRealPath());
        $sheet = $book->getSheet(0);
        $sheet->fromArray(['لغة PHP', 'توظيف (البرمجة كائنية التوجه) في PHP', 'سهل', 'رمز المقارنة الصارمة', '==', '==='], null, 'A2');
        $sheet->setCellValue('M2', 2);
        $sheet->setCellValueExplicit('N2', '=== يقارن القيمة والنوع', DataType::TYPE_FORMULA);
        (new Writer($book))->setPreCalculateFormulas(false)->save($file->getRealPath());
        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_questions', ['lesson' => 'php-objects', 'choices' => '["==","==="]', 'explanation' => '=== يقارن القيمة والنوع']);
        $sheet->setCellValue('F2', '=SUM(1,2)');
        (new Writer($book))->setPreCalculateFormulas(false)->save($file->getRealPath());
        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasErrors('workbook');
    }

    public function test_excel_round_trip(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ADMIN]));
        $this->get(self::URL.'/template')->assertOk()->assertDownload('questions-template.xlsx');
        $data = $this->get(self::URL.'/export')->assertOk()->streamedContent();
        $file = UploadedFile::fake()->createWithContent('questions.xlsx', $data);
        $sheet = (new Xlsx)->load($file->getRealPath());
        $count = DB::table('exam_questions')->count();
        $q = DB::table('exam_questions')->first();
        $this->delete(self::URL.'/all', ['confirmed' => 'yes']);
        $this->assertDatabaseCount('exam_questions', 0);
        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('exam_questions', $count);
        $this->assertDatabaseHas('exam_questions', ['prompt' => $q->prompt, 'answer' => $q->answer, 'lesson' => $q->lesson]);
        $sheet->getSheet(0)->setCellValue('M3', 0);
        (new Writer($sheet))->save($file->getRealPath());
        $this->post(self::URL.'/import', ['workbook' => $file])->assertSessionHasErrors('workbook');
        $this->assertDatabaseCount('exam_questions', $count);
    }
}
