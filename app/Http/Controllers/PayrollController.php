<?php

namespace App\Http\Controllers;

use App\Models\PayrollItem;
use App\Models\PayrollPeriod;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PayrollController extends Controller
{
    public function index(): View
    {
        $periods = PayrollPeriod::query()->withCount('payrollItems')->orderByDesc('period_year')->orderByDesc('period_month')->paginate(12);
        return view('payroll.index', compact('periods'));
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $data = $request->validate(['period_month' => ['required', 'integer', 'between:1,12'], 'period_year' => ['required', 'integer', 'between:2020,2100']]);
        $period = PayrollPeriod::query()->firstOrCreate($data, ['status' => 'draft', 'created_at' => now()]);
        return redirect()->route('payroll.index')->with('success', $period->wasRecentlyCreated ? 'Periode penggajian berhasil dibuat.' : 'Periode tersebut sudah tersedia.');
    }

    public function generate(PayrollPeriod $period, PayrollService $service): RedirectResponse
    {
        try {
            $count = $service->generate($period);
            return redirect()->route('payroll.show', $period)->with('success', "Payroll berhasil dibuat untuk {$count} karyawan.");
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['payroll' => $exception->getMessage()]);
        }
    }

    public function show(PayrollPeriod $period): View
    {
        $period->load(['payrollItems' => fn ($query) => $query->orderBy('employee_name')]);
        return view('payroll.show', compact('period'));
    }

    public function payslip(PayrollPeriod $period, PayrollItem $item): View
    {
        abort_unless($item->payroll_period_id === $period->id, 404);
        return view('payroll.payslip', compact('period', 'item'));
    }
}
