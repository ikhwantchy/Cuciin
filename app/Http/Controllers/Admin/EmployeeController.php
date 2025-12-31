<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $position = $request->get('position');
        
        $employees = Employee::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('employee_code', 'like', "%$search%");
            })
            ->when($status && $status !== 'all', function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($position && $position !== 'all', function ($q) use ($position) {
                $q->where('position', $position);
            })
            ->withCount('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'search', 'status', 'position'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'position' => 'required|in:Kasir,Admin,Kurir,Owner,Staff',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);

        // Generate employee code
        $lastEmployee = Employee::orderBy('id', 'desc')->first();
        $nextNumber = $lastEmployee ? intval(substr($lastEmployee->employee_code, 3)) + 1 : 1;
        $employeeCode = 'EMP' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Employee::create([
            'user_id' => auth()->id() ?? 1,
            'employee_code' => $employeeCode,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? '',
            'position' => $validated['position'],
            'salary' => $validated['salary'] ?? 0,
            'hire_date' => $validated['hire_date'] ?? now(),
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan baru berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['orders' => function($query) {
            $query->with(['customer', 'items.service'])
                  ->orderBy('created_at', 'desc')
                  ->limit(10);
        }]);
        
        $totalOrders = $employee->orders()->count();
        $totalTransactions = $employee->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('final_amount');

        return view('admin.employees.show', compact('employee', 'totalOrders', 'totalTransactions'));
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'position' => 'required|in:Kasir,Admin,Kurir,Owner,Staff',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $employee->update($validated);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->orders()->count() > 0) {
            return redirect()->route('admin.employees.index')
                ->with('error', 'Tidak dapat menghapus karyawan yang sudah menangani pesanan. Silakan nonaktifkan status karyawan.');
        }

        $employee->delete();
        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}