<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::when(request('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('status')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:kg,piece,both',
            'price_per_kg' => 'nullable|numeric|min:0',
            'price_per_piece' => 'nullable|numeric|min:0',
            'estimated_time' => 'required|integer|min:1',
            'estimated_unit' => 'required|in:hours,days',
            'category' => 'nullable|string|max:50',
            'price_from' => 'nullable|boolean',
            'estimate_label' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'nullable|in:active,inactive',
        ], [
            'estimated_time.required' => 'Estimasi waktu wajib diisi.',
            'estimated_time.min' => 'Estimasi waktu minimal 1.',
            'estimated_unit.required' => 'Satuan waktu wajib dipilih.',
        ]);

        // Set default status
        $validated['status'] = $validated['status'] ?? 'active';
        
        // Set default prices to 0 if not provided (to avoid NOT NULL constraint)
        $validated['price_per_kg'] = $validated['price_per_kg'] ?? 0;
        $validated['price_per_piece'] = $validated['price_per_piece'] ?? 0;
        
        // Convert estimated_time to hours for storage
        $estimatedHours = $validated['estimated_time'];
        if ($validated['estimated_unit'] === 'days') {
            $estimatedHours = $validated['estimated_time'] * 24;
        }
        
        Service::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'price_per_kg' => $validated['price_per_kg'],
            'price_per_piece' => $validated['price_per_piece'],
            'estimated_time' => $validated['estimated_time'],
            'estimated_unit' => $validated['estimated_unit'],
            'estimated_hours' => $estimatedHours,
            'category' => $validated['category'] ?? null,
            'price_from' => $request->boolean('price_from'),
            'estimate_label' => $validated['estimate_label'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 100,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:kg,piece,both',
            'price_per_kg' => 'nullable|numeric|min:0',
            'price_per_piece' => 'nullable|numeric|min:0',
            'estimated_time' => 'required|integer|min:1',
            'estimated_unit' => 'required|in:hours,days',
            'category' => 'nullable|string|max:50',
            'price_from' => 'nullable|boolean',
            'estimate_label' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'status' => 'required|in:active,inactive',
        ], [
            'estimated_time.required' => 'Estimasi waktu wajib diisi.',
            'estimated_time.min' => 'Estimasi waktu minimal 1.',
            'estimated_unit.required' => 'Satuan waktu wajib dipilih.',
        ]);

        // Set default prices to 0 if not provided
        $validated['price_per_kg'] = $validated['price_per_kg'] ?? 0;
        $validated['price_per_piece'] = $validated['price_per_piece'] ?? 0;
        
        // Convert estimated_time to hours for storage
        $estimatedHours = $validated['estimated_time'];
        if ($validated['estimated_unit'] === 'days') {
            $estimatedHours = $validated['estimated_time'] * 24;
        }

        $service->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'price_per_kg' => $validated['price_per_kg'],
            'price_per_piece' => $validated['price_per_piece'],
            'estimated_time' => $validated['estimated_time'],
            'estimated_unit' => $validated['estimated_unit'],
            'estimated_hours' => $estimatedHours,
            'category' => $validated['category'] ?? null,
            'price_from' => $request->boolean('price_from'),
            'estimate_label' => $validated['estimate_label'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 100,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function toggleStatus(Service $service)
    {
        $service->update([
            'status' => $service->status === 'active' ? 'inactive' : 'active'
        ]);

        $message = $service->status === 'active' 
            ? 'Layanan berhasil diaktifkan.' 
            : 'Layanan berhasil dinonaktifkan.';

        return redirect()->route('admin.services.index')
            ->with('success', $message);
    }

    public function destroy(Service $service)
    {
        if ($service->orderItems()->count() > 0) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Tidak dapat menghapus layanan yang sudah memiliki pesanan.');
        }

        $service->delete();
        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}