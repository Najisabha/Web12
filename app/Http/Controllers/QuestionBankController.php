<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use OpenSpout\Common\Entity\Cell\FormulaCell;
use OpenSpout\Reader\XLSX\Options;
use OpenSpout\Reader\XLSX\Reader;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class QuestionBankController extends Controller
{
    private const HEADERS = ['الوحدة', 'الدرس', 'مستوى الصعوبة', 'السؤال', 'خيار 1', 'خيار 2', 'خيار 3', 'خيار 4', 'خيار 5', 'خيار 6', 'خيار 7', 'خيار 8', 'رقم الإجابة الصحيحة', 'التفسير', 'المصدر', 'الحالة'];

    public function destroy(Request $request, int $id)
    {
        $request->validate(['confirmed' => 'required|accepted']);
        abort_unless(DB::table('exam_questions')->where('id', $id)->delete(), 404);

        return back()->with('status', 'تم حذف السؤال.');
    }

    public function clear(Request $request)
    {
        $request->validate(['confirmed' => 'required|accepted']);
        $count = DB::table('exam_questions')->delete();

        return to_route('admin.manage', 'questions')->with('status', "تم حذف جميع الأسئلة ($count).");
    }

    private function lessons()
    {
        return DB::table('course_lessons as l')->join('course_units as u', 'l.unit', '=', 'u.slug')
            ->select('l.slug', 'l.title', 'u.label', 'u.title as unit_title')->orderBy('u.position')->orderBy('l.position')->get()->keyBy('slug');
    }

    public function template()
    {
        return $this->download(false);
    }

    public function export()
    {
        return $this->download(true);
    }

    private function download(bool $export)
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet()->setTitle('الأسئلة');
        $guide = $book->createSheet()->setTitle('دليل الدروس');
        $lessons = $this->lessons();
        foreach ([$sheet, $guide] as $tab) {
            $tab->setRightToLeft(true)->freezePane('A2');
            $tab->getDefaultColumnDimension()->setWidth(24);
            $tab->getColumnDimension('B')->setWidth(48);
            $tab->getColumnDimension('D')->setWidth(55);
            $tab->getStyle($tab === $sheet ? 'A1:P1' : 'A1:D1')->getFont()->setBold(true)->getColor()->setRGB('2846B5');
        }
        $sheet->fromArray(self::HEADERS);
        $sheet->getColumnDimension('N')->setWidth(55);
        $guide->fromArray(['الوحدة', 'الدرس', 'معرّف الدرس', 'تعليمات التعبئة']);
        $guide->fromArray([['الصعوبة سهل أو متوسط أو صعب'], ['ضع من خيارين إلى ثمانية بالترتيب دون فراغات.'],
            ['رقّم الإجابة من 1 وأدخل التفسير.'], ['الحالة منشور أو مخفي. تُخفى الأسئلة عند تركها فارغة.'],
            ['يمكن استخدام معرّف الدرس مكان اسمه عند تكرار الاسم.']], null, 'D2');
        $i = 1;
        foreach ($lessons as $lesson) {
            $i++;
            foreach ([$lesson->label, $lesson->title, $lesson->slug] as $column => $value) {
                $guide->setCellValueExplicit([$column + 1, $i], $value, DataType::TYPE_STRING);
            }
        }
        if ($export) {
            $duplicates = $lessons->duplicatesStrict(fn ($lesson) => $lesson->label."\0".$lesson->title);
            $i = 1;
            foreach (DB::table('exam_questions')->orderBy('id')->cursor() as $item) {
                $lesson = $lessons[$item->lesson];
                $choices = json_decode($item->choices, true, flags: JSON_THROW_ON_ERROR);
                $title = $duplicates->containsStrict($lesson->label."\0".$lesson->title) ? $lesson->slug : $lesson->title;
                $values = [$lesson->label, $title, ManagementController::LEVELS[$item->level], $item->prompt,
                    ...array_pad($choices, 8, ''), $item->answer + 1, $item->explanation, $item->source, $item->published ? 'منشور' : 'مخفي'];
                $i++;
                foreach ($values as $column => $value) {
                    $sheet->setCellValueExplicit([$column + 1, $i], (string) $value, DataType::TYPE_STRING);
                }
            }
        }

        return response()->streamDownload(fn () => (new Xlsx($book))->save('php://output'),
            $export ? 'questions.xlsx' : 'questions-template.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function import(Request $request)
    {
        $request->validate(['workbook' => 'required|file|extensions:xlsx']);
        $path = $request->file('workbook')->getRealPath();
        $chunked = $request->has('upload');
        if ($chunked) {
            $request->validate(['upload' => 'required|uuid', 'offset' => 'required|integer|min:0', 'last' => 'required|boolean']);
            $path = $this->appendChunk($request, $path);
            if (! $request->boolean('last')) {
                return response()->noContent();
            }
        }

        try {
            $count = DB::transaction(fn () => $this->insertRows($this->rows($path)));
        } finally {
            if ($chunked) {
                @unlink($path);
            }
        }
        $message = "عدد الأسئلة المستوردة بنجاح هو $count.";
        if ($chunked) {
            $request->session()->flash('status', $message);

            return response()->json(['url' => route('admin.manage', 'questions')]);
        }

        return to_route('admin.manage', 'questions')->with('status', $message);
    }

    private function appendChunk(Request $request, string $source): string
    {
        $directory = Storage::disk('local')->path('question-imports');
        File::ensureDirectoryExists($directory);
        $key = hash('sha256', $request->user()->getAuthIdentifier().':'.$request->input('upload'));
        $path = "$directory/$key.xlsx";
        $offset = $request->integer('offset');
        if ($offset === 0) {
            foreach (glob("$directory/*.xlsx") as $old) {
                if (filemtime($old) < time() - 86400) {
                    @unlink($old);
                }
            }
        }
        $output = @fopen($path, $offset ? 'r+b' : 'xb');
        abort_unless($output, 409);
        try {
            abort_unless(flock($output, LOCK_EX) && fseek($output, 0, SEEK_END) === 0 && ftell($output) === $offset, 409);
            $input = fopen($source, 'rb');
            try {
                abort_unless(stream_copy_to_stream($input, $output) === filesize($source), 507);
            } finally {
                fclose($input);
            }
        } finally {
            fclose($output);
        }

        return $path;
    }

    private function rows(string $path): \Generator
    {
        $options = new Options;
        $options->SHOULD_PRESERVE_EMPTY_ROWS = true;
        $reader = new Reader($options);
        $hasIndexColumn = false;
        try {
            $reader->open($path);
            foreach ($reader->getSheetIterator() as $sheet) {
                if ($sheet->getName() !== 'الأسئلة') {
                    throw new \UnexpectedValueException;
                }
                foreach ($sheet->getRowIterator() as $number => $row) {
                    foreach ($row->getCells() as $column => $cell) {
                        // Excel writers may encode PHP operators as formulas. Keep the raw text only.
                        if ($cell instanceof FormulaCell) {
                            $literal = $cell->getValue();
                            if (($column >= 4 && $column <= 11 && in_array($literal, ['=', '==', '===', '=>'], true))
                                || ($column === 13 && preg_match('/^={2,3}\s+\p{Arabic}/u', $literal))) {
                                continue;
                            }
                            throw ValidationException::withMessages(['workbook' => "اكتب محتوى الصف $number كنص بدلًا من معادلة."]);
                        }
                    }
                    $values = array_pad($row->toArray(), 16, null);
                    if ($number === 1) {
                        $rawHeaders = array_map(fn ($value) => trim((string) $value), $row->toArray());
                        if (count($rawHeaders) === 17 && trim((string) $rawHeaders[0]) === 'index'
                            && array_slice($rawHeaders, 1) === self::HEADERS) {
                            $hasIndexColumn = true;
                            $values = array_slice($values, 1);
                        } elseif (count($rawHeaders) !== 16) {
                            throw ValidationException::withMessages(['workbook' => 'تأكد من مطابقة الأعمدة للقالب.']);
                        }
                    } elseif ($hasIndexColumn) {
                        $rawValues = $row->toArray();
                        if (count($rawValues) > 17) {
                            throw ValidationException::withMessages(['workbook' => 'تأكد من مطابقة الأعمدة للقالب.']);
                        }
                        $values = array_pad(array_slice($rawValues, 1), 16, null);
                    }
                    if (count($values) > 16 || ($number === 1 && $values !== self::HEADERS)) {
                        throw ValidationException::withMessages(['workbook' => 'تأكد من مطابقة الأعمدة للقالب.']);
                    }
                    if ($number > 1) {
                        yield $number => array_map(fn ($value) => trim((string) $value), $values);
                    }
                }

                return;
            }
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable) {
            throw ValidationException::withMessages(['workbook' => 'تعذّرت قراءة الملف. استخدم قالب Excel.']);
        } finally {
            $reader->close();
        }
    }

    private function normalizeLessonTitle(string $title): string
    {
        return trim(preg_replace('/[()\s]+/u', ' ', $title));
    }

    private function insertRows(iterable $rows): int
    {
        $count = 0;
        $lessons = $this->lessons();
        $items = [];
        foreach ($rows as $number => $cells) {
            if (implode('', $cells) === '') {
                continue;
            }
            [$unit, $title, $difficulty, $prompt] = $cells;
            [$answer, $explanation, $source, $status] = array_slice($cells, 12);
            $choices = array_slice($cells, 4, 8);
            while (end($choices) === '') {
                array_pop($choices);
            }
            $candidates = $lessons->filter(fn ($l) => in_array($unit, [$l->label, $l->unit_title], true));
            $matches = $candidates->filter(fn ($l) => in_array($title, [$l->title, $l->slug], true));
            if ($matches->isEmpty() && $title !== '') {
                $normalized = $this->normalizeLessonTitle($title);
                $matches = $candidates->filter(fn ($l) => $this->normalizeLessonTitle($l->title) === $normalized);
            }
            $level = array_search($difficulty, ManagementController::LEVELS, true);
            $error = match (true) {
                $matches->count() !== 1 => 'انسخ الوحدة والدرس من دليل الدروس أو استخدم معرّف الدرس مع الوحدة.',
                ! $level => 'الصعوبة المطلوبة سهل أو متوسط أو صعب.',
                $prompt === '' || mb_strlen($prompt) > 3000 => 'أدخل سؤالًا حتى 3000 حرف.',
                count($choices) < 2 || in_array('', $choices, true) || count(array_unique($choices)) !== count($choices)
                    || mb_strlen(implode("\n", $choices)) > 8000 => 'أدخل خيارات مختلفة ومتتالية بحد أقصى 8000 حرف.',
                ! preg_match('/^[1-8]$/', $answer) || $answer > count($choices) => 'رقم الإجابة لا يطابق الخيارات.',
                $explanation === '' || mb_strlen($explanation) > 4000 || mb_strlen($source) > 255 => 'تحقق من التفسير والمصدر.',
                ! in_array($status, ['', 'منشور', 'مخفي'], true) => 'الحالة منشور أو مخفي.',
                default => null,
            };
            if ($error) {
                throw ValidationException::withMessages(['workbook' => "الصف $number — $error"]);
            }
            $items[] = [
                'lesson' => $matches->first()->slug, 'prompt' => $prompt, 'level' => $level,
                'choices' => json_encode($choices, JSON_THROW_ON_ERROR), 'answer' => (int) $answer - 1,
                'explanation' => $explanation, 'source' => $source === '' ? 'بنك المنصة' : $source,
                'published' => $status === 'منشور',
            ];
            $count++;
            if (count($items) === 100) {
                DB::table('exam_questions')->insert($items);
                $items = [];
            }
        }
        if (! $count) {
            throw ValidationException::withMessages(['workbook' => 'القالب فارغ. أضف سؤالًا واحدًا على الأقل.']);
        }
        if ($items) {
            DB::table('exam_questions')->insert($items);
        }

        return $count;
    }
}
