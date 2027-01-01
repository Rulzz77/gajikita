<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::query()
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner->where('full_name', 'like', '%'.$request->string('q').'%')->orWhere('employee_code', 'like', '%'.$request->string('q').'%')->orWhere('department', 'like', '%'.$request->string('q').'%')))
            ->orderBy('full_name')->paginate(10)->withQueryString();
        return view('employees.index', compact('employees'));
    }

    public function create(): View { return view('employees.create', ['employee' => new Employee(['is_active' => true])]); }

    public function store(Request $request): RedirectResponse
    {
        Employee::query()->create($this->validated($request));
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee): View { return view('employees.edit', compact('employee')); }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $employee->update($this->validated($request));
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function deactivate(Employee $employee): RedirectResponse
    {
        $employee->update(['is_active' => false]);
        return back()->with('success', 'Karyawan berhasil dinonaktifkan.');
    }

    public function activate(Employee $employee): RedirectResponse
    {
        $employee->update(['is_active' => true]);
        return back()->with('success', 'Karyawan berhasil diaktifkan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'employee_code' => ['required', 'string', 'max:30', 'unique:employees,employee_code'.($request->route('employee') ? ','.$request->route('employee')->id : '')],
            'full_name' => ['required', 'string', 'max:150'],
            'department' => ['required', 'string', 'max:100'],
            'position' => ['required', 'string', 'max:100'],
            'basic_salary' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'position_allowance' => ['required', 'numeric', 'min:0'],
            'transport_allowance' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
