<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        $query = Customer::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('customer_code', 'like', "%$search%");
            })
            ->when($status && $status !== 'all', function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->withCount('orders')
            ->addSelect([
                'total_spending' => DB::table('orders')
                    ->selectRaw('COALESCE(SUM(final_amount), 0)')
                    ->whereColumn('customer_id', 'customers.id')
                    ->where('status', '!=', 'cancelled'),
                'last_order_date' => DB::table('orders')
                    ->selectRaw('MAX(created_at)')
                    ->whereColumn('customer_id', 'customers.id')
            ])
            ->orderBy('created_at', 'desc');
        
        // Get counts for tabs
        $counts = [
            'all' => Customer::count(),
            'active' => Customer::where('status', 'active')->count(),
            'inactive' => Customer::where('status', 'inactive')->count(),
        ];
        
        $customers = $query->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search', 'status', 'counts'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        // Generate customer code: CIIN-1712-XXX
        $prefix = 'CIIN-1712';
        $lastCustomer = Customer::where('customer_code', 'LIKE', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastCustomer && $lastCustomer->customer_code) {
            // Extract the number part after the last hyphen
            $parts = explode('-', $lastCustomer->customer_code);
            $lastNumber = (int) end($parts);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 185;
        }
        
        $customerCode = $prefix . '-' . $nextNumber;

        // Note: user_id is required by migration, set to auth user or create dummy
        Customer::create([
            'user_id' => auth()->id() ?? 1, // Temporary fix
            'customer_code' => $customerCode,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? $customerCode . '@customer.local',
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? '',
            'total_spent' => 0,
            'total_orders' => 0,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders' => function($query) {
            $query->with('items.service')
                  ->orderBy('created_at', 'desc')
                  ->limit(10);
        }]);
        
        // Calculate actual totals
        $totalOrders = $customer->orders()->count();
        $totalSpending = $customer->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('final_amount');
        $lastOrder = $customer->orders()
            ->orderBy('created_at', 'desc')
            ->first();

        return view('admin.customers.show', compact('customer', 'totalOrders', 'totalSpending', 'lastOrder'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function toggleStatus(Customer $customer)
    {
        $customer->status = $customer->status === 'active' ? 'inactive' : 'active';
        $customer->save();

        return response()->json([
            'success' => true,
            'status' => $customer->status,
            'message' => 'Status pelanggan berhasil diubah menjadi ' . ($customer->status === 'active' ? 'Aktif' : 'Tidak Aktif')
        ]);
    }

    public function destroy(Customer $customer)
    {
        if ($customer->orders()->count() > 0) {
            return redirect()->route('admin.customers.index')
                ->with('error', 'Tidak dapat menghapus pelanggan yang sudah memiliki pesanan.');
        }

        $customer->delete();
        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}