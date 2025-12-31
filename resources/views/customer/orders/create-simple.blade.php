@extends('layouts.customer')

@section('page-title', 'Buat Pesanan Baru')

@push('styles')
<style>
    body {
        background: #f5f5f5;
    }

    .order-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: white;
    }

    .order-header {
        background: white;
        padding: 1rem;
        border-bottom: 1px solid #e0e0e0;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .order-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    .order-subtitle {
        font-size: 0.875rem;
        color: #757575;
        margin: 0.25rem 0 0 0;
    }

    .form-section {
        padding: 1.5rem 1rem;
        border-bottom: 8px solid #f5f5f5;
    }

    .section-icon {
        width: 32px;
        height: 32px;
        background: #e3f2fd;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1976d2;
        font-size: 1rem;
        margin-bottom: 0.75rem;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        color: #424242;
        margin-bottom: 0.5rem;
        display: block;
        font-weight: 500;
    }

    .form-select,
    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        background: white;
        margin-bottom: 1rem;
        transition: all 0.2s;
    }

    .form-select:focus,
    .form-input:focus {
        outline: none;
        border-color: #1976d2;
        box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
    }

    .form-select option {
        padding: 1rem;
    }

    .time-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .time-option {
        padding: 0.875rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }

    .time-option:hover {
        border-color: #1976d2;
        background: #f5f9ff;
    }

    .time-option.selected {
        border-color: #1976d2;
        background: #e3f2fd;
        color: #1976d2;
        font-weight: 600;
    }

    .time-option input[type="radio"] {
        display: none;
    }

    .time-label {
        font-size: 0.9375rem;
        font-weight: 500;
    }

    .time-period {
        font-size: 0.75rem;
        color: #757575;
        margin-top: 0.25rem;
    }

    .address-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .address-option {
        padding: 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
        position: relative;
    }

    .address-option:hover {
        border-color: #1976d2;
        background: #f5f9ff;
    }

    .address-option.selected {
        border-color: #1976d2;
        background: #e3f2fd;
    }

    .address-option.selected::after {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 20px;
        height: 20px;
        background: #1976d2;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .address-option input[type="radio"] {
        display: none;
    }

    .address-label-tag {
        font-size: 0.75rem;
        color: #1976d2;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .address-text {
        font-size: 0.9375rem;
        color: #1a1a1a;
        line-height: 1.5;
        margin-bottom: 0.25rem;
    }

    .address-detail {
        font-size: 0.8125rem;
        color: #757575;
    }

    .btn-add-address {
        width: 100%;
        padding: 0.875rem;
        border: 1px dashed #bdbdbd;
        background: white;
        border-radius: 8px;
        color: #1976d2;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-add-address:hover {
        border-color: #1976d2;
        background: #f5f9ff;
    }

    .submit-section {
        padding: 1rem;
        background: white;
        border-top: 1px solid #e0e0e0;
        position: sticky;
        bottom: 0;
    }

    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: #00880f;
        color: white;
        border: none;
        border-radius: 24px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0, 136, 15, 0.3);
    }

    .btn-submit:hover {
        background: #007a0d;
        box-shadow: 0 4px 12px rgba(0, 136, 15, 0.4);
    }

    .btn-submit:disabled {
        background: #e0e0e0;
        color: #9e9e9e;
        cursor: not-allowed;
        box-shadow: none;
    }

    .info-note {
        background: #fff3e0;
        border-left: 3px solid #ff9800;
        padding: 0.875rem;
        border-radius: 4px;
        margin-top: 1rem;
    }

    .info-note-icon {
        color: #f57c00;
        margin-right: 0.5rem;
    }

    .info-note-text {
        font-size: 0.8125rem;
        color: #e65100;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .order-container {
            max-width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="order-container">
    <div class="order-header">
        <h1 class="order-title">Buat Pesanan Baru</h1>
        <p class="order-subtitle">Isi formulir di bawah untuk membuat pesanan laundry baru</p>
    </div>

    <form action="{{ route('customer.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <!-- Service Selection -->
        <div class="form-section">
            <div class="section-icon">
                <i class="fa-solid fa-shirt"></i>
            </div>
            <h2 class="section-title">Pilih Layanan</h2>
            
            <label class="form-label">Jenis Layanan</label>
            <select name="service_id" id="service_id" class="form-select" required>
                <option value="">-- Pilih Layanan --</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}" 
                        data-price="{{ $service->price }}" 
                        data-time="{{ $service->estimated_time }}">
                    {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }} ({{ $service->estimated_time }})
                </option>
                @endforeach
            </select>
        </div>

        <!-- Schedule Pickup -->
        <div class="form-section">
            <div class="section-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <h2 class="section-title">Jadwal Penjemputan</h2>
            
            <label class="form-label">Tanggal Penjemputan</label>
            <input type="date" 
                   name="pickup_date" 
                   id="pickup_date" 
                   class="form-input" 
                   min="{{ date('Y-m-d') }}" 
                   required>

            <label class="form-label">Waktu Penjemputan</label>
            <div class="time-grid" id="timeGrid">
                <label class="time-option">
                    <input type="radio" name="pickup_time" value="08:00-10:00" required>
                    <div class="time-label">08:00 - 10:00</div>
                    <div class="time-period">Pagi</div>
                </label>
                <label class="time-option">
                    <input type="radio" name="pickup_time" value="10:00-12:00" required>
                    <div class="time-label">10:00 - 12:00</div>
                    <div class="time-period">Siang</div>
                </label>
                <label class="time-option">
                    <input type="radio" name="pickup_time" value="13:00-15:00" required>
                    <div class="time-label">13:00 - 15:00</div>
                    <div class="time-period">Siang</div>
                </label>
                <label class="time-option">
                    <input type="radio" name="pickup_time" value="15:00-17:00" required>
                    <div class="time-label">15:00 - 17:00</div>
                    <div class="time-period">Sore</div>
                </label>
                <label class="time-option">
                    <input type="radio" name="pickup_time" value="17:00-19:00" required>
                    <div class="time-label">17:00 - 19:00</div>
                    <div class="time-period">Sore</div>
                </label>
            </div>
        </div>

        <!-- Address Selection -->
        <div class="form-section">
            <div class="section-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h2 class="section-title">Alamat Penjemputan</h2>
            
            <div class="address-list">
                @foreach($addresses as $address)
                <label class="address-option">
                    <input type="radio" name="address_id" value="{{ $address->id }}" required>
                    <div class="address-label-tag">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $address->label }}
                        @if($address->is_default)
                        <span style="color: #00880f;">• Default</span>
                        @endif
                    </div>
                    <div class="address-text">{{ $address->address }}</div>
                    <div class="address-detail">{{ $address->city }}, {{ $address->postal_code }}</div>
                </label>
                @endforeach
            </div>

            <button type="button" class="btn-add-address" onclick="window.location.href='{{ route('customer.addresses.create') }}?return_to=create_order'">
                <i class="fa-solid fa-plus"></i>
                Tambah Alamat Baru
            </button>

            <div class="info-note">
                <i class="fa-solid fa-info-circle info-note-icon"></i>
                <span class="info-note-text">Isi detail alamat biar driver gampang cari lokasimu pas antar makanan.</span>
            </div>
        </div>

        <!-- Notes -->
        <div class="form-section">
            <div class="section-icon">
                <i class="fa-solid fa-note-sticky"></i>
            </div>
            <h2 class="section-title">Catatan (Opsional)</h2>
            
            <textarea name="notes" 
                      class="form-input" 
                      rows="3" 
                      placeholder="Tambahkan catatan untuk pesanan Anda..."
                      style="resize: vertical; min-height: 80px;"></textarea>
        </div>

        <!-- Submit Button -->
        <div class="submit-section">
            <button type="submit" class="btn-submit" id="submitBtn">
                Pesan dan antar sekarang
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Time slot selection
    const timeOptions = document.querySelectorAll('.time-option');
    timeOptions.forEach(option => {
        option.addEventListener('click', function() {
            timeOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Address selection
    const addressOptions = document.querySelectorAll('.address-option');
    addressOptions.forEach(option => {
        option.addEventListener('click', function() {
            addressOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Form validation
    const form = document.getElementById('orderForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all required fields
        const serviceId = document.getElementById('service_id').value;
        const pickupDate = document.getElementById('pickup_date').value;
        const pickupTime = document.querySelector('input[name="pickup_time"]:checked');
        const addressId = document.querySelector('input[name="address_id"]:checked');

        if (!serviceId) {
            alert('Silakan pilih jenis layanan');
            return;
        }

        if (!pickupDate) {
            alert('Silakan pilih tanggal penjemputan');
            return;
        }

        if (!pickupTime) {
            alert('Silakan pilih waktu penjemputan');
            return;
        }

        if (!addressId) {
            alert('Silakan pilih alamat penjemputan');
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';

        // Submit form
        form.submit();
    });

    // Check if returning from add address page
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('address_added') === 'true') {
        // Scroll to address section
        document.querySelector('.address-list').scrollIntoView({ behavior: 'smooth' });
    }
});
</script>
@endpush
@endsection
