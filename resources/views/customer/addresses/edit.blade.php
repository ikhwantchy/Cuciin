@extends('layouts.customer')

@section('page-title', 'Edit Alamat')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Remove default padding/margin */
    body {
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    /* Header */
    .address-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 56px;
        background: white;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        align-items: center;
        padding: 0 1rem;
        z-index: 1002;
        gap: 1rem;
    }

    .btn-back {
        width: 40px;
        height: 40px;
        border: none;
        background: transparent;
        color: #1a1a1a;
        font-size: 1.25rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background 0.2s;
    }

    .btn-back:hover {
        background: #f5f5f5;
    }

    .header-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    /* Map Container */
    .map-container {
        position: fixed;
        top: 56px;
        left: 0;
        right: 0;
        height: calc(60vh - 56px);
        z-index: 1000;
    }

    #map {
        width: 100%;
        height: 100%;
    }

    /* Current Location Button */
    .btn-current-location {
        position: absolute;
        bottom: 1rem;
        left: 50%;
        transform: translateX(-50%);
        padding: 0.75rem 1.5rem;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        z-index: 1001;
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a1a;
        transition: all 0.2s;
    }

    .btn-current-location:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-current-location i {
        color: #00880f;
    }

    /* Bottom Sheet Form */
    .address-form-sheet {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        border-radius: 16px 16px 0 0;
        box-shadow: 0 -2px 16px rgba(0, 0, 0, 0.1);
        max-height: calc(40vh + 56px);
        overflow-y: auto;
        padding: 1.5rem;
        z-index: 1001;
    }

    /* Address Display (Readonly) */
    .address-display-field {
        padding: 0.875rem 1rem;
        background: #f5f5f5;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }

    .address-display-icon {
        color: #ff6b00;
        font-size: 1rem;
        margin-top: 0.125rem;
        flex-shrink: 0;
    }

    .address-display-text {
        flex: 1;
        font-size: 0.9375rem;
        color: #1a1a1a;
        line-height: 1.5;
    }

    /* Label Dropdown */
    .label-dropdown-container {
        position: relative;
        margin-bottom: 1rem;
    }

    .label-dropdown-selected {
        padding: 0.875rem 1rem;
        background: #f5f5f5;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.2s;
    }

    .label-dropdown-selected:hover {
        background: #ebebeb;
        border-color: #d0d0d0;
    }

    .label-dropdown-display {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .label-dropdown-display i {
        font-size: 1.25rem;
        color: #424242;
    }

    .label-dropdown-display span {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
    }

    .label-dropdown-arrow {
        font-size: 0.875rem;
        color: #757575;
        transition: transform 0.2s;
    }

    .label-dropdown-selected.active .label-dropdown-arrow {
        transform: rotate(180deg);
    }

    .label-dropdown-options {
        position: absolute;
        top: calc(100% + 0.5rem);
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        z-index: 10;
        display: none;
        overflow: hidden;
    }

    .label-dropdown-options.active {
        display: block;
        animation: dropdownFadeIn 0.2s ease;
    }

    @keyframes dropdownFadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .label-dropdown-option {
        padding: 0.875rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        transition: background 0.2s;
        position: relative;
    }

    .label-dropdown-option:hover {
        background: #f5f5f5;
    }

    .label-dropdown-option + .label-dropdown-option {
        border-top: 1px solid #f0f0f0;
    }

    .label-dropdown-option i:first-child {
        font-size: 1.125rem;
        color: #757575;
        width: 24px;
        text-align: center;
    }

    .label-dropdown-option span {
        flex: 1;
        font-size: 0.9375rem;
        font-weight: 500;
        color: #424242;
    }

    .label-dropdown-option .label-check {
        font-size: 1rem;
        color: #005ceb;
        opacity: 0;
        transition: opacity 0.2s;
    }

    .label-dropdown-option.selected .label-check {
        opacity: 1;
    }

    .label-dropdown-option.selected {
        background: #f0f7ff;
    }

    .label-dropdown-option.selected i:first-child {
        color: #005ceb;
    }

    .label-dropdown-option.selected span {
        color: #005ceb;
        font-weight: 600;
    }

    /* Form Group */
    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #424242;
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        background: white;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: #00880f;
    }

    .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        background: white;
        resize: vertical;
        min-height: 80px;
        font-family: inherit;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #00880f;
    }

    .form-label-optional {
        color: #9e9e9e;
        font-weight: 400;
    }

    /* Confirm Button */
    .btn-confirm {
        width: 100%;
        padding: 1rem;
        background: #005ceb;
        color: white;
        border: none;
        border-radius: 24px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 92, 235, 0.3);
        margin-top: 1rem;
        transition: all 0.2s;
    }

    .btn-confirm:hover {
        background: #0047b3;
        box-shadow: 0 4px 12px rgba(0, 92, 235, 0.4);
    }

    .btn-confirm:disabled {
        background: #e0e0e0;
        color: #9e9e9e;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Hidden fields container */
    .hidden-fields {
        display: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .map-container {
            height: calc(55vh - 56px);
        }

        .address-form-sheet {
            max-height: calc(45vh + 56px);
        }
    }
</style>
@endpush

@section('content')
<!-- Header -->
<div class="address-header">
    <button type="button" class="btn-back" onclick="handleBack()">
        <i class="fa-solid fa-arrow-left"></i>
    </button>
    <h1 class="header-title">Edit Alamat</h1>
</div>

<!-- Map Container -->
<div class="map-container">
    <div id="map"></div>
    <button type="button" class="btn-current-location" onclick="getCurrentLocation()">
        <i class="fa-solid fa-location-crosshairs"></i>
        <span>Gunakan Lokasi Saat Ini</span>
    </button>
</div>

<!-- Bottom Sheet Form -->
<div class="address-form-sheet">
    <form action="{{ route('customer.addresses.update', $address) }}" method="POST" id="addressForm">
        @csrf
        @method('PUT')
        
        {{-- Preserve return_to parameter --}}
        @if(request('return_to'))
            <input type="hidden" name="return_to" value="{{ request('return_to') }}">
        @endif


        <!-- Label Selection Dropdown -->
        <div class="form-group">
            <label class="form-label">Label Alamat</label>
            <div class="label-dropdown-container">
                <div class="label-dropdown-selected" id="labelDropdownSelected" onclick="toggleLabelDropdown()">
                    <div class="label-dropdown-display">
                        @php
                            $iconMap = [
                                'Rumah' => 'fa-home',
                                'Kantor' => 'fa-briefcase',
                                'Kost' => 'fa-building',
                                'Apartemen' => 'fa-city'
                            ];
                            $currentIcon = $iconMap[$address->label] ?? 'fa-home';
                        @endphp
                        <i class="fa-solid {{ $currentIcon }}" id="selectedLabelIcon"></i>
                        <span id="selectedLabelText">{{ $address->label }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-down label-dropdown-arrow"></i>
                </div>
                
                <div class="label-dropdown-options" id="labelDropdownOptions">
                    <div class="label-dropdown-option {{ $address->label == 'Rumah' ? 'selected' : '' }}" onclick="selectLabel('Rumah', 'fa-home')">
                        <i class="fa-solid fa-home"></i>
                        <span>Rumah</span>
                        <i class="fa-solid fa-check label-check"></i>
                    </div>
                    <div class="label-dropdown-option {{ $address->label == 'Kantor' ? 'selected' : '' }}" onclick="selectLabel('Kantor', 'fa-briefcase')">
                        <i class="fa-solid fa-briefcase"></i>
                        <span>Kantor</span>
                        <i class="fa-solid fa-check label-check"></i>
                    </div>
                    <div class="label-dropdown-option {{ $address->label == 'Kost' ? 'selected' : '' }}" onclick="selectLabel('Kost', 'fa-building')">
                        <i class="fa-solid fa-building"></i>
                        <span>Kost</span>
                        <i class="fa-solid fa-check label-check"></i>
                    </div>
                    <div class="label-dropdown-option {{ $address->label == 'Apartemen' ? 'selected' : '' }}" onclick="selectLabel('Apartemen', 'fa-city')">
                        <i class="fa-solid fa-city"></i>
                        <span>Apartemen</span>
                        <i class="fa-solid fa-check label-check"></i>
                    </div>
                </div>
                
                <input type="hidden" name="label" id="labelInput" value="{{ old('label', $address->label) }}">
            </div>
        </div>

        <!-- Address Display (Readonly) -->
        <div class="address-display-field">
            <i class="fa-solid fa-location-dot address-display-icon"></i>
            <div class="address-display-text" id="addressDisplay">
                {{ $address->address }}
            </div>
        </div>

        <!-- Detail Lokasi -->
        <div class="form-group">
            <label class="form-label">
                Detail lokasi <span class="form-label-optional">(opsional)</span>
            </label>
            <input type="text" 
                   name="detail_location" 
                   id="detailLocation"
                   class="form-input" 
                   placeholder="Contoh: Blok C8 No. 3"
                   value="{{ old('detail_location', $address->detail_location ?? '') }}">
        </div>

        <!-- Hidden Fields -->
        <div class="hidden-fields">
            <input type="hidden" name="recipient_name" id="recipientName" value="{{ old('recipient_name', $address->recipient_name) }}">
            <input type="hidden" name="phone" id="phone" value="{{ old('phone', $address->phone) }}">
            <input type="hidden" name="address" id="address" value="{{ old('address', $address->address) }}">
            <input type="hidden" name="district" id="district" value="{{ old('district', $address->district) }}">
            <input type="hidden" name="city" id="city" value="{{ old('city', $address->city) }}">
            <input type="hidden" name="province" id="province" value="{{ old('province', $address->province) }}">
            <input type="hidden" name="postal_code" id="postalCode" value="{{ old('postal_code', $address->postal_code) }}">
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $address->latitude) }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $address->longitude) }}">
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-confirm" id="btnConfirm">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let marker;

    // Label Dropdown Functions
    function toggleLabelDropdown() {
        const selected = document.getElementById('labelDropdownSelected');
        const options = document.getElementById('labelDropdownOptions');
        
        selected.classList.toggle('active');
        options.classList.toggle('active');
    }

    function selectLabel(label, iconClass) {
        // Update hidden input
        document.getElementById('labelInput').value = label;
        
        // Update display
        document.getElementById('selectedLabelIcon').className = `fa-solid ${iconClass}`;
        document.getElementById('selectedLabelText').textContent = label;
        
        // Update selected state in options
        const allOptions = document.querySelectorAll('.label-dropdown-option');
        allOptions.forEach(option => {
            option.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
        
        // Close dropdown
        document.getElementById('labelDropdownSelected').classList.remove('active');
        document.getElementById('labelDropdownOptions').classList.remove('active');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const container = document.querySelector('.label-dropdown-container');
        if (container && !container.contains(e.target)) {
            document.getElementById('labelDropdownSelected')?.classList.remove('active');
            document.getElementById('labelDropdownOptions')?.classList.remove('active');
        }
    });

    function initMap() {
        // Get saved location or default to Jakarta
        const savedLat = parseFloat(document.getElementById('latitude').value) || -6.2088;
        const savedLng = parseFloat(document.getElementById('longitude').value) || 106.8456;
        
        // Initialize map
        map = L.map('map').setView([savedLat, savedLng], 15);

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        // Custom marker icon (orange pin)
        const customIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-location-dot" style="font-size: 2.5rem; color: #ff6b00; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));"></i></div>',
            iconSize: [40, 40],
            iconAnchor: [20, 40]
        });

        // Add marker at saved location
        marker = L.marker([savedLat, savedLng], {
            draggable: true,
            icon: customIcon
        }).addTo(map);

        // Click on map to set location
        map.on('click', function(e) {
            setLocation(e.latlng.lat, e.latlng.lng);
        });

        // Drag marker to set location
        marker.on('dragend', function(e) {
            const position = marker.getLatLng();
            setLocation(position.lat, position.lng);
        });
    }

    function setLocation(lat, lng) {
        // Update marker position
        marker.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
        
        // Update hidden inputs
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Show loading in address display
        document.getElementById('addressDisplay').innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mencari alamat...';

        // Reverse geocode using Nominatim (OpenStreetMap)
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    const addr = data.address;
                    
                    // Build address string
                    let addressParts = [];
                    if (addr.road) addressParts.push(addr.road);
                    if (addr.house_number) addressParts.push(addr.house_number);
                    if (addr.suburb) addressParts.push(addr.suburb);
                    
                    const fullAddress = data.display_name;
                    
                    // Update display
                    document.getElementById('addressDisplay').textContent = fullAddress;
                    
                    // Update hidden fields
                    document.getElementById('address').value = fullAddress;
                    document.getElementById('district').value = addr.suburb || addr.neighbourhood || '';
                    document.getElementById('city').value = addr.city || addr.town || addr.village || '';
                    document.getElementById('province').value = addr.state || '';
                    document.getElementById('postalCode').value = addr.postcode || '';
                }
            })
            .catch(error => {
                console.log('Geocoding error:', error);
                document.getElementById('addressDisplay').textContent = 'Gagal mendapatkan alamat. Silakan coba lagi.';
            });
    }

    function getCurrentLocation() {
        if (navigator.geolocation) {
            // Show loading
            const btn = document.querySelector('.btn-current-location span');
            const originalText = btn.textContent;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mencari lokasi...';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    setLocation(position.coords.latitude, position.coords.longitude);
                    map.setView([position.coords.latitude, position.coords.longitude], 15);
                    btn.textContent = originalText;
                },
                function(error) {
                    console.log('Geolocation error:', error);
                    alert('Tidak dapat mengakses lokasi. Pastikan Anda memberikan izin lokasi.');
                    btn.textContent = originalText;
                }
            );
        } else {
            alert('Browser Anda tidak mendukung geolocation.');
        }
    }

    // Handle back button
    function handleBack() {
        const returnTo = '{{ request("return_to") }}';
        if (returnTo === 'create_order') {
            window.location.href = '{{ route("customer.orders.create") }}';
        } else {
            window.history.back();
        }
    }

    // Form validation
    document.getElementById('addressForm').addEventListener('submit', function(e) {
        const address = document.getElementById('address').value;
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;

        if (!address || !lat || !lng) {
            e.preventDefault();
            alert('Silakan pilih lokasi di peta terlebih dahulu');
            return false;
        }

        // Show loading state
        const btn = document.getElementById('btnConfirm');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
    });

    // Initialize map when page loads
    document.addEventListener('DOMContentLoaded', initMap);
</script>
@endpush
