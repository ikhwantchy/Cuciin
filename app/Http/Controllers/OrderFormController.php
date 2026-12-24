<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\OrderPlacementService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * The order form. Visitors can fill it in without an account: their choices
 * wait in the session until they have logged in or registered.
 */
class OrderFormController extends Controller
{
    private const DRAFT = 'order_draft';

    public function show(Request $request)
    {
        if ($redirect = $this->rejectStaff($request)) {
            return $redirect;
        }

        $customer = $request->user()?->customer;
        $draft = $request->session()->get(self::DRAFT, []);

        return view('orders.form', [
            'services' => Service::orderable()->get(),
            'addresses' => $customer?->addresses()->orderByDesc('is_default')->latest()->get() ?? collect(),
            'customer' => $customer,
            'draft' => $draft,
            'preselected' => $request->integer('service'),
        ]);
    }

    public function store(Request $request, OrderPlacementService $orders)
    {
        if ($redirect = $this->rejectStaff($request)) {
            return $redirect;
        }

        $customer = $request->user()?->customer;
        $data = $this->validated($request, $customer?->id);

        if (!$customer) {
            $request->session()->put(self::DRAFT, $data);
            $request->session()->put('url.intended', route('order.form'));

            return redirect()->route('login')->with('order_waiting', true);
        }

        $order = $orders->place($customer, $data);
        $request->session()->forget(self::DRAFT);

        return $order->canBePaidByCustomer()
            ? redirect()->route('customer.orders.payment', $order)->with('success', 'Pesanan ' . $order->order_number . ' dibuat. Pilih cara bayar.')
            : redirect()->route('customer.orders.show', $order)->with('success', 'Pesanan dibuat. Kami cek dulu, lalu harga akhirnya muncul di sini.');
    }

    private function validated(Request $request, ?int $customerId): array
    {
        // The form lists every service; only the ones with a quantity count.
        $request->merge(['items' => array_values(array_filter(
            (array) $request->input('items', []),
            fn ($item) => is_array($item) && !empty($item['quantity'])
        ))]);

        $newAddress = $request->input('handover') === 'pickup' && !$request->filled('address_id');

        $data = $request->validate([
            'items' => 'required|array|min:1|max:30',
            'items.*.service_id' => ['required', 'distinct', Rule::exists('services', 'id')->where('status', 'active')],
            'items.*.quantity' => 'required|integer|min:1|max:50',
            'items.*.material' => ['nullable', Rule::in(config('dosbros.materials'))],
            'handover' => 'required|in:pickup,dropoff',
            'pickup_date' => 'required|date_format:Y-m-d|after_or_equal:today|before_or_equal:+60 days',
            'pickup_time' => ['exclude_unless:handover,pickup', 'required', Rule::in(config('dosbros.pickup_slots'))],
            'address_id' => ['exclude_unless:handover,pickup', 'nullable', Rule::exists('customer_addresses', 'id')->where('customer_id', $customerId ?? 0)],
            'new_address.recipient_name' => [Rule::excludeIf(!$newAddress), 'required', 'string', 'max:255'],
            'new_address.phone' => [Rule::excludeIf(!$newAddress), 'required', 'string', 'max:20'],
            'new_address.address' => [Rule::excludeIf(!$newAddress), 'required', 'string', 'max:500'],
            'new_address.city' => [Rule::excludeIf(!$newAddress), 'required', 'string', 'max:255'],
            'new_address.detail_location' => [Rule::excludeIf(!$newAddress), 'nullable', 'string', 'max:255'],
            'notes' => 'nullable|string|max:500',
        ], [
            'items.required' => 'Pilih minimal satu layanan.',
            'items.*.quantity.max' => 'Jumlah per layanan maksimal 50.',
            'items.*.quantity.*' => 'Jumlah harus berupa angka bulat.',
            'items.*.service_id.exists' => 'Salah satu layanan sudah tidak tersedia. Pilih ulang.',
            'handover.*' => 'Pilih dijemput atau antar sendiri.',
            'pickup_date.*' => 'Pilih tanggal mulai hari ini, maksimal 60 hari ke depan.',
            'pickup_time.*' => 'Pilih jam jemput.',
            'address_id.*' => 'Alamat tidak ditemukan. Pilih alamat lain.',
            'new_address.recipient_name.*' => 'Isi nama penerima.',
            'new_address.phone.*' => 'Isi nomor telepon, maksimal 20 karakter.',
            'new_address.address.*' => 'Isi alamat lengkap.',
            'new_address.city.*' => 'Isi kota atau kecamatan.',
        ]);

        if ($data['handover'] === 'pickup' && $data['pickup_date'] === today()->toDateString()
            && now()->format('H:i') >= substr($data['pickup_time'], -5)) {
            throw ValidationException::withMessages(['pickup_time' => 'Jam jemput itu sudah lewat. Pilih jam lain atau besok.']);
        }

        return $data;
    }

    private function rejectStaff(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role === 'customer' && $user->customer) {
            return null;
        }

        return $user->role === 'customer'
            ? redirect()->route('customer.profile.edit')->with('error', 'Lengkapi profil dulu sebelum memesan.')
            : redirect('/dashboard')->with('error', 'Form ini untuk pelanggan. Buat pesanan pelanggan lewat menu Pesanan.');
    }
}
