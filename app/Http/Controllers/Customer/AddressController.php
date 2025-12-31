<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of addresses
     */
    public function index()
    {
        $customer = Auth::user()->customer;
        $addresses = $customer->addresses()->latest()->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    /**
     * Show the form for creating a new address
     */
    public function create()
    {
        return view('customer.addresses.create');
    }

    /**
     * Store a newly created address
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'district' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'detail_location' => 'nullable|string|max:255',
            'is_default' => 'boolean',
        ]);

        $customer = Auth::user()->customer;

        // If this is set as default, unset other defaults
        if ($request->is_default) {
            $customer->addresses()->update(['is_default' => false]);
        }

        // If this is the first address, make it default
        if ($customer->addresses()->count() == 0) {
            $validated['is_default'] = true;
        }

        $validated['customer_id'] = $customer->id;
        $address = CustomerAddress::create($validated);

        // Check if this is an AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil ditambahkan!',
                'address' => $address
            ]);
        }

        // Check if there's a return_to parameter
        if ($request->has('return_to') && $request->return_to === 'create_order') {
            return redirect()->route('customer.orders.create')
                ->with('success', 'Alamat berhasil ditambahkan!')
                ->with('open_address_modal', true);
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified address
     */
    public function edit(CustomerAddress $address)
    {
        // Check ownership
        if ($address->customer_id !== Auth::user()->customer->id) {
            abort(403);
        }

        return view('customer.addresses.edit', compact('address'));
    }

    /**
     * Update the specified address
     */
    public function update(Request $request, CustomerAddress $address)
    {
        // Check ownership
        if ($address->customer_id !== Auth::user()->customer->id) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'district' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'detail_location' => 'nullable|string|max:255',
            'is_default' => 'boolean',
        ]);

        // If this is set as default, unset other defaults
        if ($request->is_default) {
            Auth::user()->customer->addresses()
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update($validated);

        // Check if AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil diperbarui!',
                'address' => $address
            ]);
        }

        // Check if there's a return_to parameter
        if ($request->has('return_to') && $request->return_to === 'create_order') {
            return redirect()->route('customer.orders.create')
                ->with('success', 'Alamat berhasil diperbarui!')
                ->with('open_address_modal', true);
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil diperbarui!');
    }

    /**
     * Remove the specified address
     */
    public function destroy(CustomerAddress $address)
    {
        // Check ownership
        if ($address->customer_id !== Auth::user()->customer->id) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, set another as default
        if ($wasDefault) {
            $customer = Auth::user()->customer;
            $firstAddress = $customer->addresses()->first();
            if ($firstAddress) {
                $firstAddress->update(['is_default' => true]);
            }
        }

        // Return JSON for AJAX requests
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil dihapus!'
            ]);
        }

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat berhasil dihapus!');
    }

    /**
     * Set address as default
     */
    public function setDefault(CustomerAddress $address)
    {
        // Check ownership
        if ($address->customer_id !== Auth::user()->customer->id) {
            abort(403);
        }

        // Unset all defaults
        Auth::user()->customer->addresses()->update(['is_default' => false]);

        // Set this as default
        $address->update(['is_default' => true]);

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Alamat utama berhasil diubah!');
    }
}
