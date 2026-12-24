<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DosbrosOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['midtrans.server_key' => null]);
        $this->buyer = $this->user('customer');
        Customer::create(['user_id' => $this->buyer->id, 'customer_code' => 'C1', 'name' => 'Budi', 'email' => 'b@x.test', 'phone' => '081234567890', 'status' => 'active']);
    }

    private function user(string $role): User
    {
        return User::create(['name' => ucfirst($role), 'email' => $role . uniqid() . '@x.test', 'password' => bcrypt('secret-test'), 'role' => $role]);
    }

    private function service(string $name): Service
    {
        return Service::where('name', $name)->firstOrFail();
    }

    /** What the browser sends: every service, most with quantity 0. */
    private function form(array $quantities, array $overrides = []): array
    {
        $items = Service::orderable()->get()->mapWithKeys(fn ($service) => [$service->id => [
            'service_id' => $service->id, 'quantity' => $quantities[$service->name] ?? 0, 'material' => '',
        ]])->all();

        return array_merge([
            'items' => $items, 'handover' => 'pickup', 'pickup_date' => now()->addDay()->toDateString(), 'pickup_time' => '09:00-12:00',
            'new_address' => ['recipient_name' => 'Budi', 'phone' => '081234567890', 'address' => 'Jl. Mawar 1', 'city' => 'Serpong', 'detail_location' => 'Pagar hijau'],
            'notes' => '',
        ], $overrides);
    }

    private function order(): Order
    {
        return Order::latest('id')->firstOrFail();
    }

    public function test_the_eleven_services_replace_the_old_ones(): void
    {
        $this->assertSame(11, Service::where('status', 'active')->count());
        $this->get('/')->assertOk()->assertSee('Deepclean')->assertSee('mulai dari')->assertDontSee('Cuciin')->assertDontSee('Kata pelanggan')->assertDontSee('Hasil pengerjaan');
        foreach (['/pesan', '/services', '/contact', '/track-order', '/login', '/register', '/guest-chat'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Cuciin');
        }
    }

    public function test_fixed_prices_are_billed_at_once_with_prices_from_the_database(): void
    {
        $form = $this->form(['Deepclean' => 2, 'Ransel' => 1]);
        $deepclean = $this->service('Deepclean')->id;
        $form['items'][$deepclean] += ['price' => 1];
        $form['items'][$deepclean]['material'] = 'Canvas (Kain)';

        $this->actingAs($this->buyer)->post('/pesan', $form)->assertSessionHasNoErrors()->assertRedirect("/customer/orders/{$this->order()->id}/payment");
        $order = $this->order();
        $this->assertEquals(160000, $order->final_amount);
        $this->assertSame(['diterima', 'belum_dibayar', 'pickup'], [$order->status, $order->payment_status, $order->handover]);
        $this->assertSame(2, $order->items()->count());
        $this->assertSame('Pagar hijau', $order->address->detail_location);
        $this->assertTrue($order->isOnline());

        $this->get("/customer/orders/{$order->id}")->assertOk()->assertSee('2 Pasang')->assertSee('Canvas (Kain)')->assertSee('Dijemput')->assertSee('Batalkan Pesanan');
        $this->get("/customer/orders/{$order->id}/invoice")->assertOk()->assertSee('160.000');
        $this->get('/customer/orders')->assertOk()->assertSee('Deepclean, Ransel');
        $this->get("/customer/orders/{$order->id}/payment/qris")->assertRedirect("/customer/orders/{$order->id}/payment/qris/show");
        $this->get('/customer/dashboard')->assertOk();
    }

    public function test_starting_prices_wait_for_the_admin(): void
    {
        $this->actingAs($this->buyer)->post('/pesan', $this->form(['Repaint' => 1, 'Deepclean' => 1]))->assertSessionHasNoErrors();
        $order = $this->order();
        $this->assertSame('belum_dihitung', $order->payment_status);
        $this->assertEquals(0, $order->final_amount);
        $this->get("/customer/orders/{$order->id}")->assertOk()->assertSee('Perkiraan')->assertSee('205.000')->assertDontSee('Bayar Sekarang');
        $this->get("/customer/orders/{$order->id}/payment")->assertRedirect("/customer/orders/{$order->id}");

        $admin = $this->user('admin');
        $save = fn (array $extra) => $this->actingAs($admin)->post("/admin/orders/{$order->id}/weigh", $extra + [
            'original_status' => $order->refresh()->status, 'original_payment_status' => $order->payment_status, 'payment_status' => $order->payment_status,
            'items' => $order->items->map(fn ($item) => ['id' => $item->id, 'service_id' => $item->service_id, 'quantity' => 1, 'price' => $item->item_name === 'Repaint' ? 180000 : 55000])->all(),
        ]);
        $this->get("/admin/orders/{$order->id}")->assertForbidden();
        $this->actingAs($admin)->get("/admin/orders/{$order->id}")->assertOk()->assertSee('Harga ini sudah final');

        $save(['status' => 'dijemput'])->assertSessionHasNoErrors();
        $this->assertSame(['dijemput', 'belum_dihitung'], [$order->refresh()->status, $order->payment_status]);
        $save(['status' => 'dalam_pengerjaan'])->assertSessionHasErrors('status');
        $save(['status' => 'dijemput', 'confirm_price' => 1])->assertSessionHasNoErrors();
        $this->assertSame(['dicek', 'belum_dibayar'], [$order->refresh()->status, $order->payment_status]);
        $this->assertEquals(235000, $order->final_amount);

        $this->actingAs($this->buyer)->get("/customer/orders/{$order->id}")->assertSee('Bayar Sekarang')->assertSee('235.000');
    }

    public function test_visitor_choices_survive_login_and_registration(): void
    {
        auth()->logout();
        $form = $this->form(['Deepclean' => 3]);
        $this->post('/pesan', $form)->assertRedirect('/login');
        $this->assertSame(0, Order::count());
        $this->get('/login')->assertSee('Pesananmu tersimpan');
        $this->post('/login', ['email' => $this->buyer->email, 'password' => 'secret-test'])->assertRedirect('/pesan');
        $this->get('/pesan')->assertOk()->assertSee('Pilihanmu masih tersimpan')->assertSee('value="3"', false)->assertSee('Jl. Mawar 1');
        $this->post('/pesan', $form)->assertSessionHasNoErrors();
        $this->assertSame(1, Order::count());
        $this->get('/pesan')->assertDontSee('Pilihanmu masih tersimpan');

        $this->post('/logout');
        $this->post('/pesan', $form)->assertRedirect('/login');
        $this->post('/register', ['name' => 'Sari', 'email' => 'sari@x.test', 'phone' => '0813', 'password' => 'secret-test', 'password_confirmation' => 'secret-test'])->assertRedirect('/pesan');
        $this->get('/pesan')->assertSee('Pilihanmu masih tersimpan');
    }

    public function test_dropoff_needs_no_address_and_is_paid_in_cash_at_the_outlet(): void
    {
        $this->actingAs($this->buyer)->post('/pesan', $this->form(['Sameday' => 1], ['handover' => 'dropoff', 'pickup_time' => '', 'new_address' => ['recipient_name' => '']]))->assertSessionHasNoErrors();
        $order = $this->order();
        $this->assertNull($order->address_id);
        $this->assertTrue($order->isOnline());
        $this->assertSame(['diterima', 'dicek', 'dalam_pengerjaan', 'siap_diambil_diantar', 'selesai'], array_keys($order->progressSteps()));
        $this->get("/customer/orders/{$order->id}/payment")->assertOk()->assertSee('Tunai di Outlet');
        $this->get("/customer/orders/{$order->id}/payment/cod");
        $this->assertSame('cash', $order->refresh()->payment_method);
        $this->get("/customer/orders/{$order->id}")->assertSee('Bayar tunai saat datang ke outlet');
    }

    public function test_the_form_rejects_bad_input(): void
    {
        $this->actingAs($this->buyer);
        $other = Customer::create(['user_id' => $this->user('customer')->id, 'customer_code' => 'C2', 'name' => 'Lain', 'email' => 'l@x.test', 'phone' => '0899', 'status' => 'active']);
        $foreign = CustomerAddress::create(['customer_id' => $other->id, 'label' => 'Rumah', 'recipient_name' => 'Lain', 'phone' => '0899', 'address' => 'Jl. B', 'city' => 'X']);

        $this->post('/pesan', $this->form([]))->assertSessionHasErrors('items');
        $this->post('/pesan', $this->form(['Deepclean' => 51]))->assertSessionHasErrors('items.0.quantity');
        $this->post('/pesan', $this->form(['Deepclean' => 1.5]))->assertSessionHasErrors('items.0.quantity');
        $this->post('/pesan', $this->form(['Deepclean' => 1], ['address_id' => $foreign->id]))->assertSessionHasErrors('address_id');
        $this->post('/pesan', $this->form(['Deepclean' => 1], ['pickup_date' => now()->subDay()->toDateString()]))->assertSessionHasErrors('pickup_date');
        $this->post('/pesan', $this->form(['Deepclean' => 1], ['new_address' => []]))->assertSessionHasErrors('new_address.address');
        $this->travelTo(now()->setTime(13, 0));
        $this->post('/pesan', $this->form(['Deepclean' => 1], ['pickup_date' => now()->toDateString()]))->assertSessionHasErrors('pickup_time');
        $form = $this->form(['Deepclean' => 1]);
        $this->service('Deepclean')->update(['status' => 'inactive']);
        $this->post('/pesan', $form)->assertSessionHasErrors('items.0.service_id');
        $this->assertSame(0, Order::count());

        $this->actingAs($this->user('admin'))->get('/pesan')->assertRedirect('/dashboard');
    }

    public function test_tracking_hides_the_phone_number(): void
    {
        $this->actingAs($this->buyer)->post('/pesan', $this->form(['Deepclean' => 1]));
        auth()->logout();
        $this->post('/track-order', ['order_code' => $this->order()->order_number])->assertOk()->assertSee('Dijemput')->assertSee('Dikerjakan')->assertDontSee('081234567890')->assertDontSee('Jl. Mawar');
    }

    public function test_admin_edits_the_home_page(): void
    {
        Storage::fake('public');
        $this->actingAs($this->buyer)->get('/admin/homepage')->assertForbidden();
        $this->actingAs($this->user('admin'))->get('/admin/homepage')->assertOk();

        $values = array_diff_key(SiteSetting::values(), ['hero_image' => '']);
        $this->put('/admin/homepage', array_merge($values, ['hero_title' => 'Judul <b>Baru</b>', 'whatsapp' => '0812 3456 7890', 'hero_photo' => $this->photo('a.png')]))->assertSessionHasNoErrors();
        $this->put('/admin/homepage', array_merge($values, ['whatsapp' => 'abc']))->assertSessionHasErrors('whatsapp');
        $this->post('/admin/homepage/results', ['title' => 'Sneakers putih', 'before' => $this->photo('b.png'), 'after' => $this->photo('c.png')])->assertSessionHasNoErrors();
        $this->post('/admin/homepage/testimonials', ['name' => 'Ani', 'rating' => 5, 'message' => 'Bersih sekali'])->assertSessionHasNoErrors();
        $this->assertCount(3, Storage::disk('public')->allFiles('homepage'));

        $this->get('/')->assertOk()->assertSee('Judul <b>Baru</b>')->assertSee('wa.me/6281234567890')->assertSee('Sneakers putih')->assertSee('Bersih sekali');
        $testimonial = Testimonial::sole();
        $this->post("/admin/homepage/testimonials/{$testimonial->id}/toggle");
        $this->get('/')->assertDontSee('Bersih sekali');
        $this->delete("/admin/homepage/testimonials/{$testimonial->id}");
        $this->delete('/admin/homepage/results/' . \App\Models\WorkResult::sole()->id);
        $this->assertCount(1, Storage::disk('public')->allFiles('homepage'));
    }

    public function test_admin_manages_starting_prices(): void
    {
        $service = $this->service('Deepclean');
        $this->actingAs($this->user('admin'));
        foreach (['/admin/services', '/admin/services/create', "/admin/services/{$service->id}/edit", '/admin/orders/create', '/admin/dashboard', '/admin/reports'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->put("/admin/services/{$service->id}", ['name' => 'Deepclean', 'description' => '', 'type' => 'piece', 'price_per_piece' => 60000, 'estimated_time' => 3, 'estimated_unit' => 'days', 'status' => 'active', 'category' => 'Sepatu', 'price_from' => 1, 'estimate_label' => '2-3 hari', 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->assertTrue($service->refresh()->needsPriceCheck());
        $this->assertSame('pasang', $service->unit);
    }

    /** A 1x1 PNG, because the GD extension is not available everywhere. */
    private function photo(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }
}
