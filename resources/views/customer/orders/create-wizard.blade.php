@extends('layouts.customer')

@section('page-title', 'Buat Pesanan Baru')

@push('styles')
<style>
    /* Modern Order Wizard Styles */
    :root {
        --primary-color: #005ceb;
        --primary-dark: #0047b3;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-light: #f8fafc;
    }

    body {
        background: var(--bg-light);
    }

    /* Wizard Container */
    .wizard-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 1rem;
        min-height: 100vh;
    }

    /* Progress Steps */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .step {
        flex: 1;
        text-align: center;
        position: relative;
    }

    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 60%;
        width: 80%;
        height: 2px;
        background: var(--border-color);
        z-index: 0;
    }

    .step.active:not(:last-child)::after,
    .step.completed:not(:last-child)::after {
        background: var(--primary-color);
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
        position: relative;
        z-index: 1;
        font-weight: 600;
        color: var(--text-muted);
        transition: all 0.3s ease;
    }

    .step.active .step-circle {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        transform: scale(1.1);
    }

    .step.completed .step-circle {
        background: var(--success-color);
        border-color: var(--success-color);
        color: white;
    }

    .step-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .step.active .step-label {
        color: var(--primary-color);
        font-weight: 600;
    }

    /* Wizard Content */
    .wizard-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 1rem;
    }

    .wizard-header {
        margin-bottom: 1.5rem;
    }

    .wizard-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .wizard-subtitle {
        font-size: 0.9rem;
        color: var(--text-muted);
        line-height: 1.5;
    }

    /* Service Cards */
    .service-grid {
        display: grid;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .service-card {
        border: 2px solid var(--border-color);
        border-radius: 16px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .service-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 92, 235, 0.1);
    }

    .service-card.selected {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, #e0f2fe 0%, #f0f9ff 100%);
    }

    .service-card.selected::before {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 24px;
        height: 24px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .service-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: var(--primary-color);
        color: white;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .service-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .service-desc {
        font-size: 0.875rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin-bottom: 0.75rem;
    }

    .service-detail {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: var(--bg-light);
        border-radius: 8px;
        font-size: 0.875rem;
        color: var(--text-dark);
        font-weight: 500;
    }

    /* Calendar */
    .calendar-container {
        margin-bottom: 1.5rem;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .calendar-month {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .calendar-nav {
        display: flex;
        gap: 0.5rem;
    }

    .calendar-nav-btn {
        width: 36px;
        height: 36px;
        border: none;
        background: var(--bg-light);
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .calendar-nav-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }

    .calendar-day-label {
        text-align: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-muted);
        padding: 0.5rem;
    }

    .calendar-day {
        aspect-ratio: 1;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .calendar-day:hover:not(.disabled) {
        border-color: var(--primary-color);
        background: var(--bg-light);
    }

    .calendar-day.selected {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        font-weight: 700;
    }

    .calendar-day.disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    .calendar-day.today {
        border-color: var(--primary-color);
        color: var(--primary-color);
        font-weight: 700;
    }

    /* Time Slots */
    .time-slots {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .time-slot {
        padding: 0.875rem;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .time-slot:hover {
        border-color: var(--primary-color);
        background: var(--bg-light);
    }

    .time-slot.selected {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    /* Address Cards */
    .address-grid {
        display: grid;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .address-card {
        border: 2px solid var(--border-color);
        border-radius: 16px;
        padding: 1.25rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .address-card:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(0, 92, 235, 0.1);
    }

    .address-card.selected {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, #e0f2fe 0%, #f0f9ff 100%);
    }

    .address-card.selected::before {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 24px;
        height: 24px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 700;
    }

    .address-label {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .address-text {
        font-size: 0.9375rem;
        color: var(--text-dark);
        line-height: 1.5;
        margin-bottom: 0.5rem;
    }

    .address-detail {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    /* Summary */
    .summary-section {
        margin-bottom: 1.5rem;
    }

    .summary-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-card {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 0.75rem;
    }

    .summary-item:last-child {
        margin-bottom: 0;
    }

    .summary-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .summary-value {
        font-size: 0.9375rem;
        color: var(--text-dark);
        font-weight: 600;
        text-align: right;
    }

    /* Buttons */
    .wizard-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-wizard {
        flex: 1;
        padding: 1rem;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-back {
        background: white;
        border: 2px solid var(--border-color);
        color: var(--text-dark);
    }

    .btn-back:hover {
        border-color: var(--text-dark);
    }

    .btn-next {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);
    }

    .btn-next:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 92, 235, 0.4);
    }

    .btn-next:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .wizard-container {
            padding: 0.5rem;
        }

        .wizard-content {
            padding: 1.5rem;
            border-radius: 16px;
        }

        .wizard-title {
            font-size: 1.25rem;
        }

        .progress-steps {
            padding: 1rem;
        }

        .step-circle {
            width: 32px;
            height: 32px;
            font-size: 0.875rem;
        }

        .step-label {
            font-size: 0.625rem;
        }

        .time-slots {
            grid-template-columns: repeat(2, 1fr);
        }

        .calendar-grid {
            gap: 0.25rem;
        }

        .calendar-day {
            font-size: 0.75rem;
        }
    }

    /* Loading State */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .wizard-content {
        animation: fadeIn 0.3s ease;
    }

    /* Add Address Button */
    .btn-add-address {
        width: 100%;
        padding: 1rem;
        border: 2px dashed var(--border-color);
        background: white;
        border-radius: 12px;
        color: var(--primary-color);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-add-address:hover {
        border-color: var(--primary-color);
        background: var(--bg-light);
    }
</style>
@endpush

@section('content')
<div class="wizard-container">
    {{-- Progress Steps --}}
    <div class="progress-steps">
        <div class="step" id="step-indicator-1">
            <div class="step-circle">1</div>
            <div class="step-label">Layanan</div>
        </div>
        <div class="step" id="step-indicator-2">
            <div class="step-circle">2</div>
            <div class="step-label">Jadwal</div>
        </div>
        <div class="step" id="step-indicator-3">
            <div class="step-circle">3</div>
            <div class="step-label">Alamat</div>
        </div>
        <div class="step" id="step-indicator-4">
            <div class="step-circle">4</div>
            <div class="step-label">Review</div>
        </div>
    </div>

    <form id="orderWizardForm" action="{{ route('customer.orders.store') }}" method="POST">
        @csrf
        
        {{-- Step 1: Service Selection --}}
        <div class="wizard-step" id="step-1">
            <div class="wizard-content">
                <div class="wizard-header">
                    <h2 class="wizard-title">Pilih Jenis Layanan</h2>
                    <p class="wizard-subtitle">Pilih layanan laundry yang sesuai dengan kebutuhan Anda</p>
                </div>

                <div class="service-grid">
                    @foreach($services as $service)
                    <div class="service-card" data-service-id="{{ $service->id }}" onclick="selectService({{ $service->id }})">
                        @if($service->type == 'express')
                            <span class="service-badge">Recommended</span>
                        @endif
                        <h3 class="service-name">{{ $service->name }}</h3>
                        <p class="service-desc">{{ $service->description }}</p>
                        <div class="service-detail">
                            <i class="fa-solid fa-clock"></i> {{ $service->estimated_time }} | 
                            <i class="fa-solid fa-tag"></i> Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }}
                        </div>
                    </div>
                    @endforeach
                </div>

                <input type="hidden" name="service_id" id="selected_service_id" required>
            </div>
        </div>

        {{-- Step 2: Schedule Pickup --}}
        <div class="wizard-step" id="step-2" style="display: none;">
            <div class="wizard-content">
                <div class="wizard-header">
                    <h2 class="wizard-title">Jadwal Penjemputan</h2>
                    <p class="wizard-subtitle">Pilih tanggal dan waktu yang sesuai untuk penjemputan cucian Anda</p>
                </div>

                {{-- Calendar --}}
                <div class="calendar-container">
                    <div class="calendar-header">
                        <h3 class="calendar-month" id="calendar-month">March 2024</h3>
                        <div class="calendar-nav">
                            <button type="button" class="calendar-nav-btn" onclick="previousMonth()">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button type="button" class="calendar-nav-btn" onclick="nextMonth()">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="calendar-grid" id="calendar-grid">
                        {{-- Days labels --}}
                        <div class="calendar-day-label">Sun</div>
                        <div class="calendar-day-label">Mon</div>
                        <div class="calendar-day-label">Tue</div>
                        <div class="calendar-day-label">Wed</div>
                        <div class="calendar-day-label">Thu</div>
                        <div class="calendar-day-label">Fri</div>
                        <div class="calendar-day-label">Sat</div>
                        {{-- Days will be generated by JavaScript --}}
                    </div>
                </div>

                {{-- Time Slots --}}
                <div class="summary-title">
                    <i class="fa-solid fa-clock"></i> Pilih Waktu
                </div>
                <div class="time-slots">
                    <div class="time-slot" onclick="selectTime('08:00')">08:00 - 10:00<br><small style="font-size: 0.75rem; font-weight: 400;">Pagi</small></div>
                    <div class="time-slot" onclick="selectTime('10:00')">10:00 - 12:00<br><small style="font-size: 0.75rem; font-weight: 400;">Siang</small></div>
                    <div class="time-slot" onclick="selectTime('13:00')">13:00 - 15:00<br><small style="font-size: 0.75rem; font-weight: 400;">Siang</small></div>
                    <div class="time-slot" onclick="selectTime('15:00')">15:00 - 17:00<br><small style="font-size: 0.75rem; font-weight: 400;">Sore</small></div>
                    <div class="time-slot" onclick="selectTime('17:00')">17:00 - 19:00<br><small style="font-size: 0.75rem; font-weight: 400;">Sore</small></div>
                </div>

                <input type="hidden" name="pickup_date" id="selected_pickup_date" required>
                <input type="hidden" name="pickup_time" id="selected_pickup_time" required>
            </div>
        </div>

        {{-- Step 3: Address Selection --}}
        <div class="wizard-step" id="step-3" style="display: none;">
            <div class="wizard-content">
                <div class="wizard-header">
                    <h2 class="wizard-title">Pilih Alamat Penjemputan</h2>
                    <p class="wizard-subtitle">Pilih alamat atau tambahkan alamat baru untuk penjemputan</p>
                </div>

                <div class="address-grid">
                    @foreach($addresses as $address)
                    <div class="address-card" data-address-id="{{ $address->id }}" onclick="selectAddress({{ $address->id }})">
                        <div class="address-label">
                            <i class="fa-solid fa-location-dot"></i> {{ $address->label }}
                            @if($address->is_default)
                                <span style="color: var(--success-color); margin-left: 0.5rem;">• Default</span>
                            @endif
                        </div>
                        <div class="address-text">{{ $address->address }}</div>
                        <div class="address-detail">{{ $address->city }}, {{ $address->postal_code }}</div>
                    </div>
                    @endforeach
                </div>

                <button type="button" class="btn-add-address" onclick="goToAddAddress()">
                    <i class="fa-solid fa-plus"></i> Tambah Alamat Baru
                </button>

                <input type="hidden" name="address_id" id="selected_address_id" required>
            </div>
        </div>

        {{-- Step 4: Order Summary --}}
        <div class="wizard-step" id="step-4" style="display: none;">
            <div class="wizard-content">
                <div class="wizard-header">
                    <h2 class="wizard-title">Review Pesanan</h2>
                    <p class="wizard-subtitle">Pastikan semua informasi sudah benar sebelum membuat pesanan</p>
                </div>

                {{-- Service Summary --}}
                <div class="summary-section">
                    <div class="summary-title">
                        <i class="fa-solid fa-shirt"></i> Jenis Layanan
                    </div>
                    <div class="summary-card">
                        <div class="summary-item">
                            <span class="summary-label">Layanan</span>
                            <span class="summary-value" id="summary-service-name">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Harga</span>
                            <span class="summary-value" id="summary-service-price">-</span>
                        </div>
                    </div>
                </div>

                {{-- Schedule Summary --}}
                <div class="summary-section">
                    <div class="summary-title">
                        <i class="fa-solid fa-calendar-check"></i> Jadwal Penjemputan
                    </div>
                    <div class="summary-card">
                        <div class="summary-item">
                            <span class="summary-label">Tanggal</span>
                            <span class="summary-value" id="summary-pickup-date">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Waktu</span>
                            <span class="summary-value" id="summary-pickup-time">-</span>
                        </div>
                    </div>
                </div>

                {{-- Address Summary --}}
                <div class="summary-section">
                    <div class="summary-title">
                        <i class="fa-solid fa-location-dot"></i> Alamat Penjemputan
                    </div>
                    <div class="summary-card">
                        <div class="summary-item">
                            <span class="summary-label">Label</span>
                            <span class="summary-value" id="summary-address-label">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Alamat</span>
                            <span class="summary-value" id="summary-address-text">-</span>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="summary-section">
                    <div class="summary-title">
                        <i class="fa-solid fa-note-sticky"></i> Catatan (Opsional)
                    </div>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan untuk pesanan Anda..." style="border-radius: 12px; border: 2px solid var(--border-color); padding: 1rem;"></textarea>
                </div>
            </div>
        </div>

        {{-- Navigation Buttons --}}
        <div class="wizard-actions">
            <button type="button" class="btn-wizard btn-back" id="btn-back" onclick="previousStep()" style="display: none;">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn-wizard btn-next" id="btn-next" onclick="nextStep()" disabled>
                Lanjutkan <i class="fa-solid fa-arrow-right"></i>
            </button>
            <button type="submit" class="btn-wizard btn-next" id="btn-submit" style="display: none;">
                <i class="fa-solid fa-check"></i> Buat Pesanan Sekarang
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Form submit validation
document.getElementById('orderWizardForm').addEventListener('submit', function(e) {
    console.log('Form submitting...');
    console.log('Service ID:', document.getElementById('selected_service_id').value);
    console.log('Address ID:', document.getElementById('selected_address_id').value);
    console.log('Pickup Date:', document.getElementById('selected_pickup_date').value);
    console.log('Pickup Time:', document.getElementById('selected_pickup_time').value);
    
    // Validate all required fields
    if (!document.getElementById('selected_service_id').value) {
        e.preventDefault();
        alert('Silakan pilih layanan terlebih dahulu');
        return false;
    }
    
    if (!document.getElementById('selected_pickup_date').value) {
        e.preventDefault();
        alert('Silakan pilih tanggal penjemputan');
        return false;
    }
    
    if (!document.getElementById('selected_pickup_time').value) {
        e.preventDefault();
        alert('Silakan pilih waktu penjemputan');
        return false;
    }
    
    if (!document.getElementById('selected_address_id').value) {
        e.preventDefault();
        alert('Silakan pilih alamat penjemputan');
        return false;
    }
    
    console.log('All validations passed, submitting...');
    return true;
});

let currentStep = 1;
const totalSteps = 4;
let selectedData = {
    service: null,
    date: null,
    time: null,
    address: null
};

// Calendar variables
let currentDate = new Date();
let selectedDate = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    updateStepIndicator();
    generateCalendar();
});

// Service Selection
function selectService(serviceId) {
    // Remove previous selection
    document.querySelectorAll('.service-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selection
    const selectedCard = document.querySelector(`[data-service-id="${serviceId}"]`);
    selectedCard.classList.add('selected');
    
    // Store data
    selectedData.service = serviceId;
    document.getElementById('selected_service_id').value = serviceId;
    
    // Enable next button
    document.getElementById('btn-next').disabled = false;
}

// Calendar Functions
function generateCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Update month label
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    document.getElementById('calendar-month').textContent = `${monthNames[month]} ${year}`;
    
    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    
    // Clear previous days
    const grid = document.getElementById('calendar-grid');
    const dayLabels = grid.querySelectorAll('.calendar-day-label');
    grid.innerHTML = '';
    dayLabels.forEach(label => grid.appendChild(label));
    
    // Add empty cells for days before month starts
    for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day disabled';
        grid.appendChild(emptyDay);
    }
    
    // Add days
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day';
        dayElement.textContent = day;
        
        const dayDate = new Date(year, month, day);
        
        // Disable past dates
        if (dayDate < today.setHours(0, 0, 0, 0)) {
            dayElement.classList.add('disabled');
        } else {
            dayElement.onclick = () => selectDate(year, month, day);
        }
        
        // Mark today
        if (dayDate.toDateString() === new Date().toDateString()) {
            dayElement.classList.add('today');
        }
        
        // Mark selected
        if (selectedDate && dayDate.toDateString() === selectedDate.toDateString()) {
            dayElement.classList.add('selected');
        }
        
        grid.appendChild(dayElement);
    }
}

function selectDate(year, month, day) {
    selectedDate = new Date(year, month, day);
    selectedData.date = selectedDate.toISOString().split('T')[0];
    document.getElementById('selected_pickup_date').value = selectedData.date;
    generateCalendar();
    checkStep2Complete();
}

function previousMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    generateCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    generateCalendar();
}

// Time Selection
function selectTime(time) {
    document.querySelectorAll('.time-slot').forEach(slot => {
        slot.classList.remove('selected');
    });
    event.target.classList.add('selected');
    
    selectedData.time = time;
    document.getElementById('selected_pickup_time').value = time;
    checkStep2Complete();
}

function checkStep2Complete() {
    const nextBtn = document.getElementById('btn-next');
    nextBtn.disabled = !(selectedData.date && selectedData.time);
}

// Address Selection
function selectAddress(addressId) {
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    const selectedCard = document.querySelector(`[data-address-id="${addressId}"]`);
    selectedCard.classList.add('selected');
    
    selectedData.address = addressId;
    document.getElementById('selected_address_id').value = addressId;
    document.getElementById('btn-next').disabled = false;
}

// Navigation
function nextStep() {
    if (currentStep < totalSteps) {
        // Hide current step
        document.getElementById(`step-${currentStep}`).style.display = 'none';
        
        // Show next step
        currentStep++;
        document.getElementById(`step-${currentStep}`).style.display = 'block';
        
        // Update UI
        updateStepIndicator();
        updateButtons();
        
        // If step 4, update summary
        if (currentStep === 4) {
            updateSummary();
        }
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function previousStep() {
    if (currentStep > 1) {
        // Hide current step
        document.getElementById(`step-${currentStep}`).style.display = 'none';
        
        // Show previous step
        currentStep--;
        document.getElementById(`step-${currentStep}`).style.display = 'block';
        
        // Update UI
        updateStepIndicator();
        updateButtons();
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function updateStepIndicator() {
    for (let i = 1; i <= totalSteps; i++) {
        const stepIndicator = document.getElementById(`step-indicator-${i}`);
        stepIndicator.classList.remove('active', 'completed');
        
        if (i < currentStep) {
            stepIndicator.classList.add('completed');
        } else if (i === currentStep) {
            stepIndicator.classList.add('active');
        }
    }
}

function updateButtons() {
    const backBtn = document.getElementById('btn-back');
    const nextBtn = document.getElementById('btn-next');
    const submitBtn = document.getElementById('btn-submit');
    
    // Show/hide back button
    backBtn.style.display = currentStep > 1 ? 'flex' : 'none';
    
    // Show/hide next/submit button
    if (currentStep === totalSteps) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'flex';
    } else {
        nextBtn.style.display = 'flex';
        submitBtn.style.display = 'none';
        
        // Disable next button based on step
        if (currentStep === 1) {
            nextBtn.disabled = !selectedData.service;
        } else if (currentStep === 2) {
            nextBtn.disabled = !(selectedData.date && selectedData.time);
        } else if (currentStep === 3) {
            nextBtn.disabled = !selectedData.address;
        }
    }
}

function updateSummary() {
    // Get service data
    const serviceCard = document.querySelector(`[data-service-id="${selectedData.service}"]`);
    const serviceName = serviceCard.querySelector('.service-name').textContent;
    const servicePrice = serviceCard.querySelector('.service-detail').textContent;
    
    document.getElementById('summary-service-name').textContent = serviceName;
    document.getElementById('summary-service-price').textContent = servicePrice;
    
    // Get schedule data
    const dateObj = new Date(selectedData.date);
    const dateFormatted = dateObj.toLocaleDateString('id-ID', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    document.getElementById('summary-pickup-date').textContent = dateFormatted;
    document.getElementById('summary-pickup-time').textContent = selectedData.time;
    
    // Get address data
    const addressCard = document.querySelector(`[data-address-id="${selectedData.address}"]`);
    const addressLabel = addressCard.querySelector('.address-label').textContent.trim();
    const addressText = addressCard.querySelector('.address-text').textContent;
    
    document.getElementById('summary-address-label').textContent = addressLabel;
    document.getElementById('summary-address-text').textContent = addressText;
}

// Save wizard state and go to add address
function goToAddAddress() {
    // Save current wizard state
    sessionStorage.setItem('wizardState', JSON.stringify({
        service: selectedData.service,
        date: selectedData.date,
        time: selectedData.time,
        currentStep: currentStep
    }));
    
    // Redirect to add address with return parameter
    window.location.href = '{{ route("customer.addresses.create", ["redirect" => "order_create"]) }}';
}

// Restore wizard state on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedState = sessionStorage.getItem('wizardState');
    if (savedState) {
        try {
            const state = JSON.parse(savedState);
            
            // Restore service selection
            if (state.service) {
                setTimeout(() => {
                    selectService(state.service);
                    if (state.currentStep >= 2) {
                        nextStep();
                    }
                }, 100);
            }
            
            // Restore date selection
            if (state.date) {
                setTimeout(() => {
                    const dateObj = new Date(state.date);
                    selectDate(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate());
                }, 200);
            }
            
            // Restore time selection
            if (state.time) {
                setTimeout(() => {
                    selectTime(state.time);
                    if (state.currentStep >= 3) {
                        nextStep();
                    }
                }, 300);
            }
            
            // Clear saved state
            sessionStorage.removeItem('wizardState');
        } catch (e) {
            console.error('Error restoring wizard state:', e);
            sessionStorage.removeItem('wizardState');
        }
    }
});
</script>
@endpush
@endsection
