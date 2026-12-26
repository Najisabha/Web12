<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $students = User::query()->where('role', User::STUDENT);
        $studentCount = (clone $students)->count();
        $activeStudentCount = (clone $students)->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()))
            ->count();
        $inactiveStudentCount = $studentCount - $activeStudentCount;

        $catalog = [
            'units' => DB::table('course_units')->count(),
            'publishedUnits' => DB::table('course_units')->where('published', true)->count(),
            'lessons' => DB::table('course_lessons')->count(),
            'publishedLessons' => DB::table('course_lessons')->where('published', true)->count(),
            'topics' => DB::table('lesson_topics')->whereNull('deleted_at')->count(),
            'resources' => DB::table('study_resources')->count(),
            'publishedResources' => DB::table('study_resources')->where('published', true)->count(),
            'questions' => DB::table('exam_questions')->count(),
            'publishedQuestions' => DB::table('exam_questions')->where('published', true)->count(),
            'exams' => DB::table('exams')->count(),
            'publishedExams' => DB::table('exams')->where('published', true)->count(),
        ];
        $attempts = DB::table('exam_attempts')->whereNotNull('submitted_at');
        $results = [
            'submitted' => (clone $attempts)->count(),
            'average' => (clone $attempts)->where('total', '>', 0)->avg(DB::raw('100.0 * correct / total')),
        ];
        $payments = [
            'count' => DB::table('student_payments')->count(),
            'total' => DB::table('student_payments')->sum('amount'),
        ];
        $expiringSoon = (clone $students)->where('is_active', true)
            ->whereDate('expires_at', '>=', today())
            ->whereDate('expires_at', '<=', today()->addDays(7))->count();

        return view('dashboard.admin', [
            'studentCount' => $studentCount,
            'activeStudentCount' => $activeStudentCount,
            'inactiveStudentCount' => $inactiveStudentCount,
            'expiringSoon' => $expiringSoon,
            'catalog' => $catalog,
            'results' => $results,
            'payments' => $payments,
            'recentStudents' => (clone $students)->latest('id')->limit(5)->get(),
            'recentPayments' => DB::table('student_payments as p')->join('users as u', 'u.id', '=', 'p.student_id')
                ->whereNull('u.deleted_at')
                ->select('p.id', 'p.student_id', 'p.amount', 'p.paid_at', 'u.name as student_name')
                ->orderByDesc('p.id')->limit(5)->get(),
            'recentAttempts' => (clone $attempts)->join('users as u', 'u.id', '=', 'exam_attempts.user_id')
                ->select('exam_attempts.title', 'exam_attempts.correct', 'exam_attempts.total', 'exam_attempts.submitted_at', 'u.name as student_name')
                ->orderByDesc('exam_attempts.submitted_at')->limit(5)->get(),
        ]);
    }
}
