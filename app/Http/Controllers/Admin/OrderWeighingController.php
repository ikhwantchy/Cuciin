<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Services\OrderPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderWeighingController extends Controller
{
    /**
     * Weighing happens on the order detail page.
     */
    public function show(Order $order)
    {
        return redirect()->route('admin.orders.show', $order);
    }

    /**
     * Save the order detail form: items, fees, status and payment.
     */
    public function store(Request $request, Order $order, OrderPaymentService $payments)
    {
        $statuses = array_keys(Order::STATUSES);
        $paymentStatuses = array_keys(Order::PAYMENT_STATUSES);

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.material' => ['nullable', Rule::in(config('dosbros.materials'))],
            'items.*.quantity' => 'nullable|numeric|min:0.1',
            'items.*.id' => ['nullable', Rule::exists('order_items', 'id')->where('order_id', $order->id)],
            'admin_fee' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'status' => ['nullable', Rule::in($statuses)],
            'payment_status' => ['nullable', Rule::in($paymentStatuses)],
            'original_status' => 'nullable|string',
            'original_payment_status' => 'nullable|string',
            'payment_method' => 'nullable|in:qris,cash',
            'paid_amount' => 'nullable|numeric|min:0',
            'confirm_price' => 'nullable|boolean',
        ]);

        $input = array_intersect_key($validated, array_flip(['payment_method', 'paid_amount']));

        // A field the admin did not touch must not overwrite a change made
        // elsewhere (customer or courier) while this page was open.
        foreach (['status', 'payment_status'] as $field) {
            $value = $validated[$field] ?? null;
            if ($value !== null && $value !== ($validated["original_$field"] ?? null)) {
                $input[$field] = $value;
            }
        }

        $quantities = array_column($validated['items'], 'quantity');
        $isWeighed = count(array_filter($quantities, fn ($quantity) => $quantity !== null)) === count($validated['items']);
        // An order without a price stays that way until the admin says the
        // price is final, so moving it to "Dijemput" does not send a bill.
        $setsPrice = $order->payment_status !== 'belum_dihitung' || $request->boolean('confirm_price');

        if ($setsPrice && !$isWeighed && ($input['status'] ?? null) !== 'batal') {
            throw ValidationException::withMessages(['items' => 'Isi jumlah semua item sebelum menyimpan.']);
        }

        try {
            DB::transaction(function () use ($order, $validated, $input, $isWeighed, $setsPrice, $payments) {
                $order->notes = $validated['notes'] ?? null;

                if ($isWeighed) {
                    $this->saveItems($order, $validated, $setsPrice);
                }

                $order->save();
                $payments->applyAdminInput($order, $input);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Data pesanan berhasil disimpan.');
    }

    private function saveItems(Order $order, array $data, bool $setsPrice): void
    {
        $services = Service::findMany(array_column($data['items'], 'service_id'))->keyBy('id');
        $subtotal = 0;
        $weight = 0;
        $kgPrices = [];
        $keptIds = [];

        foreach ($data['items'] as $row) {
            $service = $services[$row['service_id']];
            $isPiece = $service->type === 'piece';
            $total = $row['quantity'] * $row['price'];
            $subtotal += $total;

            if (!$isPiece) {
                $weight += $row['quantity'];
                $kgPrices[] = $row['price'];
            }

            $item = OrderItem::updateOrCreate(
                ['id' => $row['id'] ?? null, 'order_id' => $order->id],
                [
                    'service_id' => $service->id,
                    'item_name' => $service->name,
                    'quantity' => $isPiece ? $row['quantity'] : 1,
                    'weight' => $isPiece ? 0 : $row['quantity'],
                    'price_per_unit' => $row['price'],
                    'total_price' => $total,
                ] + (array_key_exists('material', $row) ? ['material' => $row['material']] : [])
            );
            $keptIds[] = $item->id;
        }

        $order->items()->whereNotIn('id', $keptIds)->delete();

        if (!$setsPrice) {
            return;
        }

        $adminFee = $data['admin_fee'] ?? 0;
        $deliveryFee = $data['delivery_fee'] ?? 0;
        $discount = $data['discount'] ?? 0;
        $final = $subtotal + $adminFee + $deliveryFee - $discount;

        if ($final < 0) {
            throw ValidationException::withMessages(['discount' => 'Diskon melebihi total tagihan.']);
        }

        $order->fill([
            'actual_weight' => $weight ?: null,
            'total_weight' => $weight,
            'price_per_kg' => $kgPrices ? array_sum($kgPrices) / count($kgPrices) : null,
            'subtotal' => $subtotal,
            'admin_fee' => $adminFee,
            'delivery_fee' => $deliveryFee,
            'discount' => $discount,
            'total_amount' => $subtotal,
            'final_amount' => $final,
        ]);
    }
}
