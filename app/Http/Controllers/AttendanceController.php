<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSummary;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $periods = PayrollPeriod::query()->orderByDesc('period_year')->orderByDesc('period_month')->get();
        $selected = $periods->firstWhere('id', (int) $request->query('period')) ?? $periods->first();
        $employees = Employee::query()->where('is_active', true)->with(['attendanceSummaries' => fn ($query) => $query->when($selected, fn ($q) => $q->where('payroll_period_id', $selected->id))])->orderBy('full_name')->get();
        return view('attendance.index', compact('periods', 'selected', 'employees'));
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $data = $request->validate(['period_month' => ['required', 'integer', 'between:1,12'], 'period_year' => ['required', 'integer', 'between:2020,2100']]);
        $period = PayrollPeriod::query()->firstOrCreate($data, ['status' => 'draft', 'created_at' => now()]);
        return redirect()->route('attendance.index', ['period' => $period->id])->with('success', $period->wasRecentlyCreated ? 'Periode baru berhasil dibuat.' : 'Periode tersebut sudah tersedia.');
    }

    public function upsert(Request $request, Employee $employee): RedirectResponse
    {
        $data = $request->validate(['payroll_period_id' => ['required', 'exists:payroll_periods,id'], 'present_days' => ['required', 'integer', 'between:0,31'], 'overtime_hours' => ['required', 'numeric', 'between:0,300'], 'unpaid_leave_days' => ['required', 'integer', 'between:0,31'], 'bonus' => ['required', 'numeric', 'min:0'], 'other_deductions' => ['required', 'numeric', 'min:0']]);
        $period = PayrollPeriod::query()->findOrFail($data['payroll_period_id']);
        if ($period->status !== 'draft') {
            throw ValidationException::withMessages(['attendance' => 'Absensi tidak dapat diubah karena periode sudah diproses.']);
        }
        AttendanceSummary::query()->updateOrCreate(['employee_id' => $employee->id, 'payroll_period_id' => $period->id], [
            'present_days' => $data['present_days'], 'overtime_hours' => $data['overtime_hours'], 'unpaid_leave_days' => $data['unpaid_leave_days'], 'bonus' => $data['bonus'], 'other_deductions' => $data['other_deductions'], 'updated_at' => now(),
        ]);
        return back()->with('success', 'Ringkasan absensi berhasil disimpan.');
    }
}
