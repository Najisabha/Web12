<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $counts = User::query()->where('role', User::STUDENT)
            ->selectRaw('is_active, COUNT(*) AS total')
            ->groupBy('is_active')
            ->pluck('total', 'is_active');

        $activeStudentCount = (int) ($counts[1] ?? 0);
        $inactiveStudentCount = (int) ($counts[0] ?? 0);

        return view('dashboard.admin', [
            'studentCount' => $activeStudentCount + $inactiveStudentCount,
            'activeStudentCount' => $activeStudentCount,
            'inactiveStudentCount' => $inactiveStudentCount,
        ]);
    }
}
