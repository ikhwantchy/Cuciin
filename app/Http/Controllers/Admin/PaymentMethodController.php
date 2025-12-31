<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::when(request('type'), function ($query, $type) {
                $query->where('type', $type);
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('is_active', $status === 'active');
            })
            ->ordered()
            ->paginate(15);

        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('admin.payment-methods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:transfer,qris,va,ewallet,cash',
            'provider' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'instructions' => 'nullable|string',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Nama metode pembayaran wajib diisi.',
            'type.required' => 'Tipe pembayaran wajib dipilih.',
            'logo.image' => 'File harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('payment-methods', 'public');
            $validated['logo_path'] = $path;
        }

        // Set default sort_order
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        PaymentMethod::create($validated);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:transfer,qris,va,ewallet,cash',
            'provider' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'instructions' => 'nullable|string',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Nama metode pembayaran wajib diisi.',
            'type.required' => 'Tipe pembayaran wajib dipilih.',
            'logo.image' => 'File harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($paymentMethod->logo_path) {
                Storage::disk('public')->delete($paymentMethod->logo_path);
            }
            
            $path = $request->file('logo')->store('payment-methods', 'public');
            $validated['logo_path'] = $path;
        }

        // Set default sort_order
        $validated['sort_order'] = $validated['sort_order'] ?? $paymentMethod->sort_order ?? 0;

        $paymentMethod->update($validated);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function toggleStatus(PaymentMethod $paymentMethod)
    {
        $paymentMethod->update([
            'is_active' => !$paymentMethod->is_active
        ]);

        $message = $paymentMethod->is_active 
            ? 'Metode pembayaran berhasil diaktifkan.' 
            : 'Metode pembayaran berhasil dinonaktifkan.';

        return redirect()->route('admin.payment-methods.index')
            ->with('success', $message);
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        // Delete logo if exists
        if ($paymentMethod->logo_path) {
            Storage::disk('public')->delete($paymentMethod->logo_path);
        }

        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
