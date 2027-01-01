<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PayrollPeriod;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $latestPeriods = PayrollPeriod::query()->withCount('payrollItems')->orderByDesc('period_year')->orderByDesc('period_month')->limit(6)->get();
        $latestProcessed = $latestPeriods->firstWhere('status', 'processed');
        $totalNet = $latestProcessed ? $latestProcessed->payrollItems()->sum('net_salary') : 0;

        return view('dashboard', [
            'activeEmployees' => Employee::query()->where('is_active', true)->count(),
            'inactiveEmployees' => Employee::query()->where('is_active', false)->count(),
            'periodCount' => PayrollPeriod::query()->count(),
            'latestPeriods' => $latestPeriods,
            'latestProcessed' => $latestProcessed,
            'totalNet' => $totalNet,
            'recentEmployees' => Employee::query()->latest()->limit(5)->get(),
        ]);
    }
}
