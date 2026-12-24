@extends($customer ? 'layouts.customer' : 'layouts.public')

@section('title', 'Pesan Cuci Sepatu & Tas')
@section('page-title', 'Buat Pesanan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/order-form.css') }}">
@endpush

@php
    // After a validation error old() wins; otherwise the choices made before logging in.
    $value = fn (string $key, $default = null) => old($key, data_get($draft, $key, $default));
    $chosen = collect($value('items', $preselected ? [['service_id' => $preselected, 'quantity' => 1]] : []))->keyBy('service_id');
    $handover = $value('handover', 'pickup');
    $addressId = old('address_id', isset($draft['new_address']) ? null : ($draft['address_id'] ?? $addresses->first()?->id));
    $isNewAddress = $addresses->isEmpty() || !$addressId;
@endphp

@section('content')
<div class="order-page">
    <h1>Buat pesanan</h1>

    @if($draft && $customer)
        <div class="alert alert-success">Pilihanmu masih tersimpan. Cek lagi, lalu tekan <strong>Buat Pesanan</strong>.</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach(array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('order.store') }}" method="POST" id="orderForm">
        @csrf
        <div class="order-layout">
            <div>
                <fieldset class="order-block">
                    <legend><span class="step-number">1</span>Pilih layanan</legend>
                    @forelse($services->groupBy(fn ($service) => $service->category ?: 'Lainnya') as $category => $group)
                        <h2 class="order-group-title">{{ $category }}</h2>
                        @foreach($group as $service)
                            @php $line = $chosen->get($service->id); @endphp
                            <div class="service-line" data-service data-name="{{ $service->name }}" data-price="{{ $service->type === 'piece' ? (float) $service->price : 0 }}" data-check="{{ $service->needsPriceCheck() ? 1 : 0 }}">
                                <input type="hidden" name="items[{{ $service->id }}][service_id]" value="{{ $service->id }}">
                                <div>
                                    <strong>{{ $service->name }}</strong>
                                    <span class="service-price">{{ $service->price_from ? 'mulai ' : '' }}Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }}</span>
                                    <small class="d-block">{{ $service->description }} Estimasi {{ lcfirst($service->estimate) }}.</small>
                                </div>
                                <div class="stepper">
                                    <button type="button" data-step="-1" aria-label="Kurangi {{ $service->name }}">&minus;</button>
                                    <input type="number" name="items[{{ $service->id }}][quantity]" value="{{ $line['quantity'] ?? 0 }}" min="0" max="50" inputmode="numeric" aria-label="Jumlah {{ $service->name }}">
                                    <button type="button" data-step="1" aria-label="Tambah {{ $service->name }}">+</button>
                                </div>
                                <div class="service-material">
                                    <label class="form-label small mb-1" for="material{{ $service->id }}">Bahan</label>
                                    <select class="form-select" id="material{{ $service->id }}" name="items[{{ $service->id }}][material]">
                                        <option value="">Pilih bahan (opsional)</option>
                                        @foreach(config('dosbros.materials') as $material)
                                            <option @selected(($line['material'] ?? '') === $material)>{{ $material }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    @empty
                        <p>Layanan sedang diperbarui. <a href="{{ \App\Models\SiteSetting::whatsappUrl() }}">Pesan lewat WhatsApp</a>.</p>
                    @endforelse
                </fieldset>

                <fieldset class="order-block">
                    <legend><span class="step-number">2</span>Dijemput atau antar sendiri</legend>
                    <div class="choice-row">
                        <label class="choice">
                            <input type="radio" name="handover" value="pickup" @checked($handover === 'pickup')>
                            <i class="fa-solid fa-motorcycle"></i>
                            <span><strong>Dijemput kurir</strong><small>{{ \App\Models\SiteSetting::get('pickup_area') }}</small></span>
                        </label>
                        <label class="choice">
                            <input type="radio" name="handover" value="dropoff" @checked($handover === 'dropoff')>
                            <i class="fa-solid fa-store"></i>
                            <span><strong>Antar sendiri ke outlet</strong><small>{{ \App\Models\SiteSetting::get('address') }}</small></span>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="order-block">
                    <legend><span class="step-number">3</span>Jadwal dan alamat</legend>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="pickup_date" data-pickup-label="Tanggal jemput" data-dropoff-label="Rencana datang ke outlet">Tanggal jemput</label>
                            <input type="date" class="form-control" id="pickup_date" name="pickup_date" value="{{ $value('pickup_date') }}" min="{{ today()->toDateString() }}" max="{{ today()->addDays(60)->toDateString() }}" required>
                        </div>
                        <div class="col-sm-6" data-pickup-only>
                            <label class="form-label" for="pickup_time">Jam jemput</label>
                            <select class="form-select" id="pickup_time" name="pickup_time" data-required>
                                <option value="">Pilih jam</option>
                                @foreach(config('dosbros.pickup_slots') as $slot)
                                    <option @selected($value('pickup_time') === $slot)>{{ $slot }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div data-pickup-only>
                        @if($addresses->isNotEmpty())
                            <div class="choice-row mb-3">
                                @foreach($addresses as $address)
                                    <label class="choice">
                                        <input type="radio" name="address_id" value="{{ $address->id }}" @checked((int) $addressId === $address->id)>
                                        <span><strong>{{ $address->label }}</strong><small>{{ $address->full_address }}</small></span>
                                    </label>
                                @endforeach
                                <label class="choice">
                                    <input type="radio" name="address_id" value="" @checked($isNewAddress)>
                                    <span><strong>Alamat baru</strong><small>Isi di bawah</small></span>
                                </label>
                            </div>
                        @endif
                        <div class="row g-3" id="newAddress">
                            <div class="col-sm-6">
                                <label class="form-label" for="recipient_name">Nama penerima</label>
                                <input class="form-control" id="recipient_name" name="new_address[recipient_name]" value="{{ $value('new_address.recipient_name', $customer?->name) }}" maxlength="255" autocomplete="name" data-required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="phone">Nomor telepon</label>
                                <input type="tel" class="form-control" id="phone" name="new_address[phone]" value="{{ $value('new_address.phone', $customer?->phone) }}" maxlength="20" autocomplete="tel" data-required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Alamat lengkap</label>
                                <textarea class="form-control" id="address" name="new_address[address]" rows="2" maxlength="500" autocomplete="street-address" data-required>{{ $value('new_address.address') }}</textarea>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="city">Kota / kecamatan</label>
                                <input class="form-control" id="city" name="new_address[city]" value="{{ $value('new_address.city') }}" maxlength="255" data-required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="detail_location">Patokan (opsional)</label>
                                <input class="form-control" id="detail_location" name="new_address[detail_location]" value="{{ $value('new_address.detail_location') }}" maxlength="255">
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="order-block">
                    <legend><span class="step-number">4</span>Catatan (opsional)</legend>
                    <textarea class="form-control" name="notes" rows="3" maxlength="500" aria-label="Catatan" placeholder="Contoh: ada noda getah di sepatu kiri">{{ $value('notes') }}</textarea>
                </fieldset>
            </div>

            <aside class="order-summary" aria-live="polite">
                <div class="order-summary-head">Ringkasan</div>
                <div class="order-summary-body">
                    <ul id="summaryItems"></ul>
                    <div class="summary-total"><span id="totalLabel">Total</span><span id="total">Rp 0</span></div>
                    <p class="summary-note" id="summaryNote"></p>
                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitOrder">{{ $customer ? 'Buat Pesanan' : 'Lanjut' }}</button>
                    @unless($customer)
                        <p class="summary-note mt-2 mb-0">Setelah ini kamu masuk atau daftar akun. Isian di atas tetap tersimpan.</p>
                    @endunless
                </div>
            </aside>
        </div>

        <div class="order-bar" @if($customer) style="--order-bar-offset: 56px;" @endif>
            <div><span id="barLabel">Total</span><strong id="barTotal">Rp 0</strong></div>
            <button type="submit" class="btn btn-primary btn-lg" id="submitOrderBar">{{ $customer ? 'Buat Pesanan' : 'Lanjut' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('orderForm');
    const rupiah = amount => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    const lines = [...form.querySelectorAll('[data-service]')];
    const newAddress = document.getElementById('newAddress');

    function updateSummary() {
        const list = document.getElementById('summaryItems');
        let total = 0, count = 0, needsCheck = false;
        list.replaceChildren();

        lines.forEach(line => {
            const quantity = Math.max(0, parseInt(line.querySelector('input[type=number]').value) || 0);
            line.classList.toggle('is-chosen', quantity > 0);
            if (!quantity) return;

            const amount = quantity * Number(line.dataset.price);
            count += quantity;
            total += amount;
            needsCheck ||= line.dataset.check === '1';

            const item = document.createElement('li');
            const name = document.createElement('span');
            const price = document.createElement('span');
            name.textContent = `${quantity} x ${line.dataset.name}`;
            price.textContent = amount ? rupiah(amount) : 'dicek dulu';
            item.append(name, price);
            list.append(item);
        });

        document.getElementById('total').textContent = rupiah(total);
        document.getElementById('barTotal').textContent = rupiah(total);
        document.getElementById('totalLabel').textContent = needsCheck ? 'Perkiraan' : 'Total';
        document.getElementById('barLabel').textContent = needsCheck ? 'Perkiraan' : 'Total';
        document.getElementById('summaryNote').textContent = !count ? 'Belum ada layanan dipilih.'
            : needsCheck ? 'Ada layanan "mulai dari". Harga akhir muncul setelah barang kami cek, baru kamu bayar.'
            : 'Harga pasti. Kamu bisa langsung bayar setelah pesanan dibuat.';
        document.getElementById('submitOrder').disabled = !count;
        document.getElementById('submitOrderBar').disabled = !count;
    }

    function updateHandover() {
        const pickup = form.querySelector('[name=handover]:checked')?.value === 'pickup';
        const saved = form.querySelector('[name=address_id]:checked');
        const wantsNew = pickup && !(saved && saved.value);

        form.querySelectorAll('[data-pickup-only]').forEach(el => { el.hidden = !pickup; });
        newAddress.hidden = !wantsNew;
        document.getElementById('pickup_time').required = pickup;
        newAddress.querySelectorAll('[data-required]').forEach(el => { el.required = wantsNew; });
        const label = form.querySelector('[data-pickup-label]');
        label.textContent = pickup ? label.dataset.pickupLabel : label.dataset.dropoffLabel;
    }

    form.addEventListener('click', event => {
        const button = event.target.closest('[data-step]');
        if (!button) return;
        const input = button.parentElement.querySelector('input');
        input.value = Math.min(50, Math.max(0, (parseInt(input.value) || 0) + Number(button.dataset.step)));
        updateSummary();
    });
    form.addEventListener('input', updateSummary);
    form.addEventListener('change', updateHandover);
    form.addEventListener('submit', () => { document.getElementById('submitOrder').disabled = true; document.getElementById('submitOrderBar').disabled = true; });
    // Coming back with the browser's back button must not leave the button locked.
    window.addEventListener('pageshow', () => { updateSummary(); updateHandover(); });
    updateSummary();
    updateHandover();
})();
</script>
@endpush
