<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $buyer;
    private Customer $customer;
    private Employee $courier;
    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['midtrans.server_key' => null]);

        $this->admin = $this->user('admin');
        $this->buyer = $this->user('customer');
        $this->customer = Customer::create(['user_id' => $this->buyer->id, 'customer_code' => 'C1', 'name' => 'Budi', 'email' => 'b@x.test', 'phone' => '0811', 'address' => 'Jl. A', 'status' => 'active']);
        $this->courier = Employee::create(['user_id' => $this->user('employee')->id, 'employee_code' => 'E1', 'name' => 'Rudi', 'email' => 'r@x.test', 'phone' => '0812', 'address' => 'Jl. B', 'position' => 'Kurir', 'salary' => 1, 'hire_date' => now(), 'status' => 'active']);
        $this->service = Service::create(['name' => 'Cuci', 'type' => 'kg', 'price_per_kg' => 12000, 'estimated_time' => 24, 'estimated_unit' => 'hours', 'estimated_hours' => 24, 'status' => 'active']);
    }

    private function user(string $role): User
    {
        return User::create(['name' => ucfirst($role), 'email' => $role . uniqid() . '@x.test', 'password' => 'secret-test', 'role' => $role]);
    }

    /** Places an order the way the customer form does. */
    private function placeOrder(): Order
    {
        $address = CustomerAddress::create(['customer_id' => $this->customer->id, 'label' => 'Rumah', 'recipient_name' => 'Budi', 'phone' => '0811', 'address' => 'Jl. A', 'city' => 'Depok']);
        $this->actingAs($this->buyer)->post('/pesan', [
            'items' => [['service_id' => $this->service->id, 'quantity' => 1]], 'handover' => 'pickup', 'address_id' => $address->id,
            'pickup_date' => now()->addDay()->toDateString(), 'pickup_time' => '09:00-12:00', 'notes' => '',
        ])->assertSessionHasNoErrors();

        return Order::latest('id')->firstOrFail();
    }

    /** Submits every field of the admin order detail form. */
    private function save(Order $order, array $overrides = [], $quantity = 3)
    {
        $order->refresh();
        $form = [
            'original_status' => $order->status, 'original_payment_status' => $order->payment_status,
            'items' => $order->items->map(fn ($item) => ['id' => $item->id, 'service_id' => $item->service_id, 'price' => 12000, 'quantity' => $quantity])->all(),
            'notes' => '', 'admin_fee' => 0, 'delivery_fee' => 0, 'discount' => 0,
            'status' => $order->status, 'payment_status' => $order->payment_status, 'confirm_price' => 1,
        ];
        if (!$order->isOnline()) {
            $form += ['payment_method' => $order->payment_method];
        }
        $form['paid_amount'] = $order->paid_amount;

        $response = $this->actingAs($this->admin)->post("/admin/orders/{$order->id}/weigh", array_merge($form, $overrides));
        $order->refresh();

        return $response;
    }

    private function counterOrder(array $overrides = []): Order
    {
        $this->actingAs($this->admin)->post('/admin/orders', array_merge([
            'customer_id' => $this->customer->id, 'customer_name' => '', 'customer_phone' => '', 'employee_id' => $this->courier->id,
            'items' => [['service_id' => $this->service->id, 'price' => 12000, 'quantity' => 3]],
            'pickup_date' => now()->toDateString(), 'estimated_completion' => now()->addDays(2)->toDateString(),
            'status' => 'dalam_pengerjaan', 'payment_status' => 'belum_dibayar', 'payment_method' => '', 'paid_amount' => '', 'notes' => '',
        ], $overrides))->assertSessionHasNoErrors()->assertSessionHas('success');

        return Order::latest('id')->firstOrFail();
    }

    public function test_first_weighing_bills_the_order(): void
    {
        $order = $this->placeOrder();
        $this->save($order)->assertSessionHasNoErrors();

        $this->assertSame(['dicek', 'belum_dibayar'], [$order->status, $order->payment_status]);
        $this->assertEquals(36000, $order->final_amount);
        $this->assertNotNull($order->weighed_at);

        $this->actingAs($this->buyer)->get("/customer/orders/{$order->id}")->assertOk()->assertSee('3 Kg');
        $this->get("/customer/orders/{$order->id}/invoice")->assertOk()->assertSee('3 Kg');
        $this->post('/track-order', ['order_code' => $order->order_number])->assertOk()->assertSee('3 Kg');
    }

    public function test_admin_save_keeps_the_selected_statuses(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        foreach (['siap_diambil_diantar', 'dalam_pengantaran'] as $status) {
            $this->save($order, ['status' => $status]);
            $this->assertSame($status, $order->status);
        }
        $this->save($order, ['status' => 'selesai', 'payment_status' => 'lunas']);
        $this->assertSame(['selesai', 'lunas'], [$order->status, $order->payment_status]);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->completed_at);

        $this->save($order, ['notes' => 'ubah catatan saja']);
        $this->assertSame(['selesai', 'lunas'], [$order->status, $order->payment_status]);
        $this->assertEquals(36000, $order->payments()->where('status', 'paid')->sum('amount'));
    }

    public function test_untouched_fields_do_not_undo_a_payment_made_meanwhile(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        app(\App\Services\OrderPaymentService::class)->settle($order, 'qris');

        $this->save($order, ['original_payment_status' => 'belum_dibayar', 'payment_status' => 'belum_dibayar', 'status' => 'siap_diambil_diantar']);
        $this->assertSame(['siap_diambil_diantar', 'lunas'], [$order->status, $order->payment_status]);
    }

    public function test_cash_payment_records_change_and_can_be_reopened(): void
    {
        $order = $this->counterOrder();
        $this->assertNotNull($order->estimated_completion);
        $this->save($order, ['payment_method' => 'cash', 'paid_amount' => 20000])->assertSessionHasErrors('paid_amount');

        $this->save($order, ['payment_method' => 'cash', 'paid_amount' => 50000])->assertSessionHasNoErrors();
        $this->assertSame(['lunas', 'cash'], [$order->payment_status, $order->payment_method]);
        $this->assertEquals(14000, $order->change_amount);

        $this->save($order, ['payment_status' => 'belum_dibayar']);
        $this->save($order);
        $this->assertSame('belum_dibayar', $order->payment_status);
        $this->assertEquals(0, $order->payments()->where('status', 'paid')->sum('amount'));
    }

    public function test_paid_order_with_a_higher_bill_becomes_partially_paid(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        $this->save($order, ['payment_status' => 'lunas']);
        $this->save($order, [], 4);
        $this->assertSame('bayar_sebagian', $order->payment_status);

        $this->save($order, ['payment_status' => 'lunas'], 4);
        $this->assertEquals(48000, $order->payments()->where('status', 'paid')->sum('amount'));
    }

    public function test_counter_order_paid_in_cash_on_creation(): void
    {
        $order = $this->counterOrder(['payment_method' => 'cash', 'paid_amount' => 40000]);
        $this->assertSame('lunas', $order->payment_status);
        $this->assertEquals(4000, $order->change_amount);
        $this->assertSame(1, $order->payments()->count());
    }

    public function test_removed_items_are_deleted(): void
    {
        $order = $this->counterOrder(['items' => array_fill(0, 2, ['service_id' => $this->service->id, 'price' => 12000, 'quantity' => 1])]);
        $keep = $order->items->first();
        $this->save($order, ['items' => [['id' => $keep->id, 'service_id' => $this->service->id, 'price' => 12000, 'quantity' => 1]]]);
        $this->assertSame([$keep->id], $order->items()->pluck('id')->all());
    }

    public function test_unweighed_order_needs_a_weight_unless_it_is_cancelled(): void
    {
        $order = $this->placeOrder();
        $this->save($order, [], null)->assertSessionHasErrors('items');
        $this->save($order, ['status' => 'batal'], null)->assertSessionHasNoErrors();
        $this->assertSame(['batal', 'dibatalkan'], [$order->status, $order->payment_status]);
    }

    public function test_cod_reaches_the_assigned_courier(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        $this->actingAs($this->buyer);
        $this->get("/customer/orders/{$order->id}/payment/cod")->assertRedirect("/customer/orders/{$order->id}");
        $this->get("/customer/orders/{$order->id}/payment/cod");
        $this->assertSame('cod', $order->refresh()->payment_method);
        $payment = $order->payments()->sole();

        $courier = $this->courier->user ?? User::find($this->courier->user_id);
        $this->actingAs($courier)->post("/employee/payments/{$payment->id}/mark-paid")->assertForbidden();

        $this->actingAs($this->admin)->put("/admin/orders/{$order->id}/employee", ['employee_id' => $this->courier->id]);
        $this->actingAs($courier)->get('/employee/orders')->assertOk()->assertSee($order->order_number)->assertDontSee('mark-paid');
        $this->save($order, ['status' => 'dalam_pengantaran']);
        $this->assertSame('dalam_pengantaran', $order->status);

        foreach (['/employee/dashboard', '/employee/orders', '/employee/orders/today', "/employee/orders/{$order->id}"] as $url) {
            $this->actingAs($courier)->get($url)->assertOk()->assertSee("payments/{$payment->id}/mark-paid");
        }
        $this->post("/employee/payments/{$payment->id}/mark-paid")->assertSessionHas('success');
        $this->assertSame('lunas', $order->refresh()->payment_status);
        $this->assertSame('paid', $order->payments()->sole()->status);

        $this->actingAs($this->buyer)->get("/customer/orders/{$order->id}/payment/cod")->assertSessionHas('error');
        $this->assertSame('lunas', $order->refresh()->payment_status);
    }

    public function test_simulated_online_payments_are_labelled_and_never_settle(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        $this->actingAs($this->buyer);

        foreach (['qris' => 'qris', 'va?bank=mandiri' => 'va'] as $path => $page) {
            $this->get("/customer/orders/{$order->id}/payment/$path")->assertRedirect("/customer/orders/{$order->id}/payment/$page/show");
            $this->flushSession();
            $this->actingAs($this->buyer)->get("/customer/orders/{$order->id}/payment/$page/show")->assertOk()->assertSee('SIMULASI');
        }
        $this->getJson("/customer/orders/{$order->id}/check-payment-status")->assertJson(['status' => 'pending', 'redirect' => null]);
        $this->assertSame('menunggu_pembayaran', $order->refresh()->payment_status);
        $this->assertSame(1, $order->payments()->count());
        $this->get("/customer/orders/{$order->id}")->assertOk()->assertSee('Ganti Metode Pembayaran');

        $this->actingAs($this->admin)->postJson("/admin/orders/{$order->id}/generate-qris")->assertJson(['success' => true, 'simulation' => true]);
        $this->postJson("/admin/orders/{$order->id}/check-qris-status")->assertJson(['status' => 'pending']);
    }

    public function test_webhook_requires_a_valid_signature(): void
    {
        $order = $this->placeOrder();
        $this->save($order);
        $payload = ['order_id' => $order->order_number . '-1766500000', 'status_code' => '200', 'gross_amount' => '36000.00', 'transaction_status' => 'settlement', 'payment_type' => 'qris'];
        $sign = fn (string $key) => $payload + ['signature_key' => hash('sha512', $payload['order_id'] . '20036000.00' . $key)];

        foreach (['/midtrans/notification', '/payment/webhook/midtrans'] as $url) {
            $this->postJson($url, $payload)->assertForbidden();
            $this->postJson($url, $sign(''))->assertForbidden();
        }
        config(['midtrans.server_key' => 'test-key']);
        $this->postJson('/midtrans/notification', $sign('wrong'))->assertForbidden();
        $this->assertSame('belum_dibayar', $order->refresh()->payment_status);

        $this->postJson('/midtrans/notification', $sign('test-key'))->assertOk();
        $this->postJson('/midtrans/notification', $sign('test-key'))->assertOk();
        $this->assertSame(['dicek', 'lunas'], [$order->refresh()->status, $order->payment_status]);
        $this->assertSame(1, $order->payments()->count());
    }

    public function test_customer_cancel_uses_the_same_status_as_admin(): void
    {
        $order = $this->placeOrder();
        $this->actingAs($this->buyer)->post("/customer/orders/{$order->id}/cancel");
        $this->assertSame('batal', $order->refresh()->status);

        $paid = $this->placeOrder();
        $this->save($paid);
        $this->save($paid, ['payment_status' => 'lunas']);
        $this->actingAs($this->buyer)->post("/customer/orders/{$paid->id}/cancel")->assertSessionHas('error');
        $this->assertSame('dicek', $paid->refresh()->status);
    }

    public function test_public_status_pages_work(): void
    {
        $order = $this->placeOrder();
        auth()->logout();
        foreach (['/services', '/contact', '/customer/check-status'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->post('/customer/check-status', ['code' => $order->order_number])->assertOk()->assertSee('Diterima');
        $this->post('/customer/check-status', ['code' => 'NOPE'])->assertRedirect('/customer/check-status');
    }

    public function test_manual_payments_and_filters(): void
    {
        $order = $this->counterOrder();
        $payment = fn (int $amount) => ['order_id' => $order->id, 'amount' => $amount, 'payment_method' => 'transfer', 'payment_date' => now()->toDateString()];
        $this->post('/admin/payments', $payment(10000))->assertSessionHas('success');
        $this->assertSame('bayar_sebagian', $order->refresh()->payment_status);
        $this->post('/admin/payments', $payment(26000));
        $this->assertSame('lunas', $order->refresh()->payment_status);

        $row = $order->payments()->first();
        $this->get("/admin/payments/{$row->id}")->assertRedirect("/admin/orders/{$order->id}");
        foreach (["/admin/payments/{$row->id}/edit", '/admin/payments/create', '/admin/payments?payment_status=lunas', '/admin/payments?payment_status=gagal', "/admin/orders/{$order->id}", '/admin/orders', '/admin/orders/create', '/admin/dashboard', '/admin/reports?status=dalam_pengerjaan'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
