<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboard.admin', [
            'studentCount' => User::query()->where('role', User::STUDENT)->count(),
        ]);
    }
}
