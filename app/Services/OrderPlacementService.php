<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Turns a validated order form into an order. Prices are always read from the
 * services table; whatever price the browser showed is ignored.
 */
class OrderPlacementService
{
    public function place(Customer $customer, array $data): Order
    {
        return DB::transaction(function () use ($customer, $data) {
            $services = Service::where('status', 'active')->findMany(array_column($data['items'], 'service_id'))->keyBy('id');
            $needsCheck = $services->contains(fn (Service $service) => $service->needsPriceCheck());
            $isPickup = $data['handover'] === 'pickup';

            $rows = [];
            foreach ($data['items'] as $item) {
                $service = $services[$item['service_id']];
                $isPiece = $service->type === 'piece';
                $rows[] = [
                    'service_id' => $service->id,
                    'item_name' => $service->name,
                    'material' => $item['material'] ?? null,
                    'weight' => null,
                    'quantity' => $item['quantity'],
                    'price_per_unit' => $service->price,
                    'total_price' => $isPiece ? $item['quantity'] * $service->price : 0,
                    'status' => 'pending',
                ];
            }
            $total = array_sum(array_column($rows, 'total_price'));

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'placed_online' => true,
                'handover' => $data['handover'],
                'address_id' => $isPickup ? $this->addressId($customer, $data) : null,
                'order_date' => now(),
                'pickup_date' => $data['pickup_date'],
                'pickup_time' => $isPickup ? $data['pickup_time'] : null,
                'total_weight' => 0,
                'subtotal' => $needsCheck ? 0 : $total,
                'total_amount' => $needsCheck ? 0 : $total,
                'discount' => 0,
                'final_amount' => $needsCheck ? 0 : $total,
                'status' => 'diterima',
                'payment_status' => $needsCheck ? 'belum_dihitung' : 'belum_dibayar',
                'notes' => $data['notes'] ?? null,
            ]);
            $order->items()->createMany($rows);

            return $order;
        });
    }

    private function addressId(Customer $customer, array $data): int
    {
        if (!empty($data['address_id'])) {
            return (int) $data['address_id'];
        }

        return $customer->addresses()->create($data['new_address'] + [
            'label' => 'Rumah',
            'is_default' => !$customer->addresses()->exists(),
        ])->id;
    }
}
