@extends('layouts.customer')

@section('page-title', 'Buat Pesanan Baru')

@push('styles')
<style>
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .order-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Form Sections */
    .form-section {
        background: white;
        margin-bottom: 0.75rem;
        padding: 1rem;
        border-radius: 12px;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .section-icon {
        width: 24px;
        height: 24px;
        color: #047857;
        font-size: 1.125rem;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Date Input */
    .date-input {
        width: 100%;
        padding: 0.875rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        background: white;
    }

    .date-input:focus {
        outline: none;
        border-color: #047857;
    }

    /* Service & Time Selection - Shared Styles */
    .selection-label {
        font-size: 0.875rem;
        color: #424242;
        margin-bottom: 0.75rem;
        display: block;
        font-weight: 500;
    }

    .selection-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .selection-card {
        padding: 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }

    .selection-card:hover {
        border-color: #047857;
    }

    .selection-card.selected {
        border-color: #047857;
        background: #d1fae5;
    }

    .selection-card input[type="radio"] {
        display: none;
    }

    .selection-text {
        font-size: 0.9375rem;
        font-weight: 500;
        color: #1a1a1a;
        margin-bottom: 0.25rem;
    }

    .selection-card.selected .selection-text {
        color: #047857;
        font-weight: 600;
    }

    .selection-subtext {
        font-size: 0.8125rem;
        color: #757575;
    }

    .selection-card.selected .selection-subtext {
        color: #047857;
    }

    /* Collapsed Display */
    .selected-display {
        display: none;
        padding: 1rem;
        border: 1.5px solid #047857;
        border-radius: 8px;
        background: #d1fae5;
        cursor: pointer;
        align-items: center;
        justify-content: space-between;
    }

    .selected-display.active {
        display: flex;
    }

    .selected-text {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #047857;
    }

    .change-btn {
        font-size: 0.875rem;
        color: #047857;
        font-weight: 500;
    }

    .selection-grid.collapsed {
        display: none;
    }

    /* Address Section */
    .address-selected {
        padding: 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        margin-bottom: 0.75rem;
    }

    .address-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .address-label-tag {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.8125rem;
        color: #047857;
        font-weight: 600;
    }

    .address-label-tag i {
        font-size: 0.875rem;
    }

    .address-default {
        font-size: 0.75rem;
        color: #00880f;
        font-weight: 600;
    }

    .address-text {
        font-size: 0.9375rem;
        color: #1a1a1a;
        line-height: 1.5;
        margin-bottom: 0.25rem;
        font-weight: 500;
    }

    .address-detail {
        font-size: 0.8125rem;
        color: #757575;
    }

    .btn-change-address {
        width: 100%;
        padding: 0.875rem;
        border: 1.5px solid #047857;
        background: white;
        border-radius: 8px;
        color: #047857;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-change-address:hover {
        background: #d1fae5;
    }

    /* Address Modal/Dropdown */
    .address-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: flex-end;
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .address-modal.active {
        display: flex;
    }

    .address-modal-content {
        background: white;
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        border-radius: 16px 16px 0 0;
        height: 70vh;
        max-height: 70vh;
        display: flex;
        flex-direction: column;
        animation: slideUpSmooth 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
    }

    @keyframes slideUpSmooth {
        0% {
            transform: translateY(100%);
        }
        100% {
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .address-modal.active {
        animation: fadeIn 0.25s ease;
    }

    .address-modal-header {
        padding: 1rem;
        border-bottom: 1px solid #e0e0e0;
        flex-shrink: 0;
        background: white;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 16px 16px 0 0;
    }

    .address-modal-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Search Box */
    .address-search-container {
        padding: 0 1rem 1rem 1rem;
        background: white;
        border-bottom: 1px solid #e0e0e0;
        flex-shrink: 0;
        position: relative;
    }

    .address-search-box {
        position: relative;
    }

    .address-search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #ff6b00;
        font-size: 1rem;
    }

    .address-search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        transition: all 0.2s;
        background: #f5f5f5;
    }

    .address-search-input:focus {
        outline: none;
        border-color: #ff6b00;
        background: white;
    }

    .address-search-input::placeholder {
        color: #9e9e9e;
    }

    /* Search Dropdown */
    .search-results-dropdown {
        position: absolute;
        top: 100%;
        left: 1rem;
        right: 1rem;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        max-height: 300px;
        overflow-y: auto;
        z-index: 100;
        margin-top: 0.5rem;
        display: none;
    }

    .search-results-dropdown.active {
        display: block;
    }

    .search-result-item {
        padding: 0.875rem 1rem;
        cursor: pointer;
        transition: background 0.2s;
        border-bottom: 1px solid #f5f5f5;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    .search-result-item:hover {
        background: #f5f5f5;
    }

    .search-result-icon {
        color: #757575;
        font-size: 1rem;
        margin-top: 0.125rem;
        flex-shrink: 0;
    }

    .search-result-text {
        flex: 1;
    }

    .search-result-name {
        font-size: 0.9375rem;
        font-weight: 500;
        color: #1a1a1a;
        margin-bottom: 0.25rem;
    }

    .search-result-detail {
        font-size: 0.8125rem;
        color: #757575;
    }

    .search-loading {
        padding: 1rem;
        text-align: center;
        color: #757575;
        font-size: 0.875rem;
    }

    .search-no-results {
        padding: 1rem;
        text-align: center;
        color: #757575;
        font-size: 0.875rem;
    }

    /* Quick Save Form */
    .quick-save-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 10002;
        display: none;
        align-items: flex-end;
    }

    .quick-save-overlay.active {
        display: flex;
        animation: fadeIn 0.25s ease;
    }

    .quick-save-form {
        background: white;
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        border-radius: 16px 16px 0 0;
        max-height: 85vh;
        overflow-y: auto;
        animation: slideUpSmooth 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        padding: 1.5rem;
    }

    .quick-save-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 1.5rem;
    }

    .qs-form-group {
        margin-bottom: 1.25rem;
    }

    .qs-form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #424242;
        margin-bottom: 0.5rem;
    }

    .qs-readonly-field {
        padding: 0.875rem 1rem;
        background: #f5f5f5;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }

    .qs-readonly-icon {
        color: #ff6b00;
        font-size: 1rem;
        margin-top: 0.125rem;
    }

    .qs-label-options {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .qs-label-option {
        flex: 1;
        min-width: calc(50% - 0.375rem);
    }

    .qs-label-option input[type="radio"] {
        display: none;
    }

    .qs-label-box {
        padding: 0.75rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }

    .qs-label-option input[type="radio"]:checked + .qs-label-box {
        border-color: #00880f;
        background: #e8f5e9;
        color: #00880f;
        font-weight: 600;
    }

    .qs-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        transition: all 0.2s;
    }

    .qs-input:focus {
        outline: none;
        border-color: #00880f;
    }

    .qs-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        resize: vertical;
        min-height: 80px;
        transition: all 0.2s;
    }

    .qs-textarea:focus {
        outline: none;
        border-color: #00880f;
    }

    .qs-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .qs-btn {
        flex: 1;
        padding: 1rem;
        border-radius: 24px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .qs-btn-cancel {
        background: #f5f5f5;
        color: #424242;
    }

    .qs-btn-cancel:hover {
        background: #e0e0e0;
    }

    .qs-btn-save {
        background: #00880f;
        color: white;
        box-shadow: 0 2px 8px rgba(0, 136, 15, 0.3);
    }

    .qs-btn-save:hover {
        background: #007a0d;
        box-shadow: 0 4px 12px rgba(0, 136, 15, 0.4);
    }

    .qs-btn-save:disabled {
        background: #e0e0e0;
        color: #9e9e9e;
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-add-address-header {
        padding: 0.5rem 1rem;
        border: none;
        background: #047857;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        white-space: nowrap;
    }

    .btn-add-address-header:hover {
        background: #064e3b;
    }

    .address-modal-body {
        padding: 1rem;
        padding-bottom: 2rem;
        overflow-y: scroll;
        -webkit-overflow-scrolling: touch;
        flex: 1 1 auto;
        overscroll-behavior: contain;
        position: relative;
    }

    .address-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    @media (max-width: 480px) {
        .address-grid {
            grid-template-columns: 1fr;
        }
    }

    .address-option {
        padding: 1rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
        margin-bottom: 0.75rem;
    }

    .address-option:hover {
        border-color: #047857;
        background: #ecfdf5;
    }

    .address-option.selected {
        border-color: #047857;
        background: #d1fae5;
    }

    .address-option input[type="radio"] {
        display: none;
    }

    .btn-add-address {
        width: 100%;
        padding: 0.875rem;
        border: 1.5px dashed #bdbdbd;
        background: white;
        border-radius: 8px;
        color: #047857;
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
        border-color: #047857;
        background: #ecfdf5;
    }

    /* Hamburger Menu Button */
    .btn-address-menu {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        width: 32px;
        height: 32px;
        border: none;
        background: transparent;
        color: #757575;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: all 0.2s;
        z-index: 11;
    }

    .btn-address-menu:hover {
        background: #f5f5f5;
    }

    /* Address Menu Dropdown */
    .address-menu-dropdown {
        position: absolute;
        top: 3rem;
        right: 0.75rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        min-width: 140px;
        z-index: 12;
        display: none;
        overflow: hidden;
    }

    .address-menu-dropdown.active {
        display: block;
        animation: fadeInDown 0.2s ease;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .address-menu-item {
        padding: 0.875rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        transition: background 0.2s;
        border: none;
        background: white;
        width: 100%;
        text-align: left;
        font-size: 0.9375rem;
        color: #1a1a1a;
    }

    .address-menu-item:hover {
        background: #f5f5f5;
    }

    .address-menu-item i {
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    .address-menu-item.edit i {
        color: #047857;
    }

    .address-menu-item.delete {
        color: #d32f2f;
    }

    .address-menu-item.delete i {
        color: #d32f2f;
    }

    .address-menu-item + .address-menu-item {
        border-top: 1px solid #f0f0f0;
    }

    /* Notes */
    .notes-textarea {
        width: 100%;
        padding: 0.875rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        background: white;
        resize: vertical;
        min-height: 80px;
        font-family: inherit;
    }

    .notes-textarea:focus {
        outline: none;
        border-color: #047857;
    }

    .notes-textarea::placeholder {
        color: #9e9e9e;
    }

    /* Info Note */
    .info-note {
        background: #fff3e0;
        border-left: 3px solid #ff9800;
        padding: 0.875rem;
        border-radius: 4px;
        margin-top: 0.75rem;
        display: flex;
        align-items: start;
        gap: 0.5rem;
    }

    .info-note-icon {
        color: #f57c00;
        margin-top: 0.125rem;
        font-size: 1rem;
    }

    .info-note-text {
        font-size: 0.8125rem;
        color: #e65100;
        line-height: 1.5;
        flex: 1;
    }

    /* Submit Button */
    .submit-section {
        padding: 1rem;
        background: white;
        position: sticky;
        bottom: 0;
        border-top: 1px solid #e0e0e0;
    }

    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: #047857;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(4, 120, 87, 0.3);
    }

    .btn-submit:hover {
        background: #064e3b;
        box-shadow: 0 4px 12px rgba(4, 120, 87, 0.4);
    }

    .btn-submit:disabled {
        background: #e0e0e0;
        color: #9e9e9e;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Toast Notification */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        max-width: 90%;
    }

    .toast.success {
        border-left: 4px solid #00880f;
    }

    .toast.error {
        border-left: 4px solid #d32f2f;
    }

    .toast-icon {
        font-size: 1.25rem;
    }

    .toast.success .toast-icon {
        color: #00880f;
    }

    .toast.error .toast-icon {
        color: #d32f2f;
    }

    .toast-message {
        font-size: 0.9375rem;
        color: #1a1a1a;
        font-weight: 500;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Confirmation Popup */
    .confirm-popup {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 10001;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .confirm-popup.active {
        display: flex;
    }

    .confirm-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        max-width: 320px;
        width: 100%;
        animation: popIn 0.3s ease;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }

    @keyframes popIn {
        from {
            transform: scale(0.8);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .confirm-icon {
        width: 48px;
        height: 48px;
        background: #ffebee;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: #d32f2f;
        font-size: 1.5rem;
    }

    .confirm-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a1a1a;
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .confirm-message {
        font-size: 0.9375rem;
        color: #757575;
        text-align: center;
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }

    .confirm-actions {
        display: flex;
        gap: 0.75rem;
    }

    .confirm-btn {
        flex: 1;
        padding: 0.875rem;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .confirm-btn-cancel {
        background: #f5f5f5;
        color: #424242;
    }

    .confirm-btn-cancel:hover {
        background: #e0e0e0;
    }

    .confirm-btn-delete {
        background: #d32f2f;
        color: white;
    }

    .confirm-btn-delete:hover {
        background: #b71c1c;
    }

    @media (max-width: 768px) {
        .order-container {
            max-width: 100%;
        }

        .toast {
            top: 10px;
            right: 10px;
            left: 10px;
            max-width: none;
        }
    }
</style>
@endpush

@section('content')
<div class="order-container">
    <form action="{{ route('customer.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <!-- Service Selection -->
        <div class="form-section">
            <div class="section-header">
                <i class="fa-solid fa-shirt section-icon"></i>
                <h2 class="section-title">Pilih Layanan</h2>
            </div>
            
            <!-- Collapsed Service Display -->
            <div class="selected-display" id="serviceSelectedDisplay">
                <span class="selected-text" id="serviceSelectedText">Pilih layanan</span>
                <span class="change-btn">Ubah</span>
            </div>

            <!-- Service Grid -->
            <div class="selection-grid" id="serviceGrid">
                @foreach($services as $service)
                <label class="selection-card">
                    <input type="radio" name="service_id" value="{{ $service->id }}" 
                           data-name="{{ $service->name }}"
                           data-price="{{ $service->price }}"
                           data-unit="{{ $service->unit }}"
                           data-time="{{ $service->estimated_time }}" required>
                    <div class="selection-text">{{ $service->name }}</div>
                    <div class="selection-subtext">Rp {{ number_format($service->price, 0, ',', '.') }}/{{ $service->unit }}</div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Schedule Pickup -->
        <div class="form-section">
            <div class="section-header">
                <i class="fa-solid fa-calendar-check section-icon"></i>
                <h2 class="section-title">Jadwal Penjemputan</h2>
            </div>
            
            <label class="selection-label">Tanggal Penjemputan</label>
            <input type="date" 
                   name="pickup_date" 
                   id="pickup_date" 
                   class="date-input" 
                   min="{{ date('Y-m-d') }}" 
                   required>

            <label class="selection-label" style="margin-top: 1rem;">Waktu Penjemputan</label>
            
            <!-- Collapsed Time Display -->
            <div class="selected-display" id="timeSelectedDisplay">
                <span class="selected-text" id="timeSelectedText">Pilih waktu</span>
                <span class="change-btn">Ubah</span>
            </div>

            <!-- Time Grid -->
            <div class="selection-grid" id="timeGrid">
                <label class="selection-card">
                    <input type="radio" name="pickup_time" value="08:00-10:00" required>
                    <div class="selection-text">08:00 - 10:00</div>
                    <div class="selection-subtext">Pagi</div>
                </label>
                <label class="selection-card">
                    <input type="radio" name="pickup_time" value="10:00-12:00" required>
                    <div class="selection-text">10:00 - 12:00</div>
                    <div class="selection-subtext">Siang</div>
                </label>
                <label class="selection-card">
                    <input type="radio" name="pickup_time" value="13:00-15:00" required>
                    <div class="selection-text">13:00 - 15:00</div>
                    <div class="selection-subtext">Siang</div>
                </label>
                <label class="selection-card">
                    <input type="radio" name="pickup_time" value="15:00-17:00" required>
                    <div class="selection-text">15:00 - 17:00</div>
                    <div class="selection-subtext">Sore</div>
                </label>
                <label class="selection-card">
                    <input type="radio" name="pickup_time" value="17:00-19:00" required>
                    <div class="selection-text">17:00 - 19:00</div>
                    <div class="selection-subtext">Sore</div>
                </label>
            </div>
        </div>

        <!-- Address Selection -->
        <div class="form-section">
            <div class="section-header">
                <i class="fa-solid fa-location-dot section-icon"></i>
                <h2 class="section-title">Alamat Penjemputan</h2>
            </div>
            
            <!-- Selected Address Display -->
            <div class="address-selected" id="selectedAddressDisplay">
                @if($addresses->count() > 0)
                    @php
                        $defaultAddress = $addresses->where('is_default', true)->first() ?? $addresses->first();
                    @endphp
                    <div class="address-header">
                        <div class="address-label-tag">
                            <i class="fa-solid fa-location-dot"></i>
                            <span id="displayAddressLabel">{{ $defaultAddress->label }}</span>
                            @if($defaultAddress->is_default)
                            <span class="address-default">• Default</span>
                            @endif
                        </div>
                    </div>
                    <div class="address-text" id="displayAddressText">{{ $defaultAddress->address }}</div>
                    <div class="address-detail" id="displayAddressDetail">{{ $defaultAddress->city }}, {{ $defaultAddress->postal_code }}</div>
                    <input type="hidden" name="address_id" id="selected_address_id" value="{{ $defaultAddress->id }}" required>
                @else
                    <div class="address-text">Belum ada alamat</div>
                @endif
            </div>

            <button type="button" class="btn-change-address" id="btnChangeAddress">
                <i class="fa-solid fa-repeat"></i>
                Ganti alamat
            </button>

            <div class="info-note">
                <i class="fa-solid fa-info-circle info-note-icon"></i>
                <span class="info-note-text">Isi detail alamat biar driver gampang cari lokasimu pas antar cucian.</span>
            </div>
        </div>

        <!-- Notes -->
        <div class="form-section">
            <div class="section-header">
                <i class="fa-solid fa-note-sticky section-icon"></i>
                <h2 class="section-title">Catatan (Opsional)</h2>
            </div>
            
            <textarea name="notes" 
                      class="notes-textarea" 
                      placeholder="Tambahkan catatan untuk pesanan Anda..."></textarea>
        </div>

        <!-- Submit Button -->
        <div class="submit-section">
            <button type="submit" class="btn-submit" id="submitBtn">
                Minta Penjemputan
            </button>
        </div>
    </form>

    <!-- Address Modal -->
    <div class="address-modal" id="addressModal">
        <div class="address-modal-content">
            <div class="address-modal-header">
                <h3 class="address-modal-title">Pilih Alamat Penjemputan</h3>
                <button type="button" class="btn-add-address-header" id="btnAddAddressModal">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah</span>
                </button>
            </div>
            
            <!-- Search Box -->
            <div class="address-search-container">
                <div class="address-search-box">
                    <i class="fa-solid fa-magnifying-glass address-search-icon"></i>
                    <input type="text" 
                           class="address-search-input" 
                           id="addressSearchInput"
                           placeholder="Cari lokasi...">
                </div>
                
                <!-- Search Results Dropdown -->
                <div class="search-results-dropdown" id="searchResultsDropdown"></div>
            </div>
            
            <div class="address-modal-body">
                <div class="address-grid">
                    @foreach($addresses as $address)
                    <label class="address-option" data-address-id="{{ $address->id }}" style="position: relative;">
                        <input type="radio" name="address_modal" value="{{ $address->id }}" 
                               data-label="{{ $address->label }}"
                               data-address="{{ $address->address }}"
                               data-city="{{ $address->city }}"
                               data-postal="{{ $address->postal_code }}"
                               data-default="{{ $address->is_default ? 'true' : 'false' }}"
                               {{ ($address->is_default || $loop->first) ? 'checked' : '' }}>
                        
                        <!-- Hamburger Menu -->
                        <button type="button" 
                                class="btn-address-menu" 
                                onclick="toggleAddressMenu(event, {{ $address->id }})"
                                title="Menu">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>
                        
                        <!-- Menu Dropdown -->
                        <div class="address-menu-dropdown" id="addressMenu{{ $address->id }}">
                            <button type="button" 
                                    class="address-menu-item edit" 
                                    onclick="editAddress(event, {{ $address->id }})">
                                <i class="fa-solid fa-pen"></i>
                                <span>Ubah</span>
                            </button>
                            <button type="button" 
                                    class="address-menu-item delete" 
                                    onclick="deleteAddress(event, {{ $address->id }})">
                                <i class="fa-solid fa-trash"></i>
                                <span>Hapus</span>
                            </button>
                        </div>

                        <div class="address-header">
                            <div class="address-label-tag">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $address->label }}
                                @if($address->is_default)
                                <span class="address-default">• Default</span>
                                @endif
                            </div>
                        </div>
                        <div class="address-text">{{ $address->address }}</div>
                        <div class="address-detail">{{ $address->city }}, {{ $address->postal_code }}</div>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Save Form Overlay -->
    <div class="quick-save-overlay" id="quickSaveOverlay">
        <div class="quick-save-form">
            <h3 class="quick-save-title">Simpan Alamat</h3>
            
            <!-- Hidden fields -->
            <input type="hidden" id="qs_address" value="">
            <input type="hidden" id="qs_lat" value="">
            <input type="hidden" id="qs_lng" value="">
            <input type="hidden" id="qs_city" value="">
            <input type="hidden" id="qs_district" value="">
            <input type="hidden" id="qs_province" value="">
            <input type="hidden" id="qs_postal" value="">
            
            <!-- Address Display -->
            <div class="qs-form-group">
                <label class="qs-form-label">Alamat</label>
                <div class="qs-readonly-field">
                    <i class="fa-solid fa-location-dot qs-readonly-icon"></i>
                    <div id="qs_address_display"></div>
                </div>
            </div>
            
            <!-- Label Selection -->
            <div class="qs-form-group">
                <label class="qs-form-label">Label</label>
                <div class="qs-label-options">
                    <label class="qs-label-option">
                        <input type="radio" name="qs_label" value="Rumah" checked>
                        <div class="qs-label-box">🏠 Rumah</div>
                    </label>
                    <label class="qs-label-option">
                        <input type="radio" name="qs_label" value="Kantor">
                        <div class="qs-label-box">🏢 Kantor</div>
                    </label>
                    <label class="qs-label-option">
                        <input type="radio" name="qs_label" value="Kost">
                        <div class="qs-label-box">🏘️ Kost</div>
                    </label>
                    <label class="qs-label-option">
                        <input type="radio" name="qs_label" value="Apartemen">
                        <div class="qs-label-box">🏙️ Apartemen</div>
                    </label>
                </div>
            </div>
            
            <!-- Recipient Name -->
            <div class="qs-form-group">
                <label class="qs-form-label">Nama Penerima</label>
                <input type="text" id="qs_name" class="qs-input" value="{{ auth()->user()->name }}" required>
            </div>
            
            <!-- Phone -->
            <div class="qs-form-group">
                <label class="qs-form-label">No Telepon</label>
                <input type="tel" id="qs_phone" class="qs-input" value="{{ auth()->user()->phone }}" required>
            </div>
            
            <!-- Detail Lokasi (Optional) -->
            <div class="qs-form-group">
                <label class="qs-form-label">Detail lokasi (opsional)</label>
                <input type="text" id="qs_detail" class="qs-input" placeholder="Contoh: Blok C8 No. 3">
            </div>
            
            <!-- Patokan (Optional) -->
            <div class="qs-form-group">
                <label class="qs-form-label">Patokan (opsional)</label>
                <textarea id="qs_notes" class="qs-textarea" placeholder="Contoh: Sebelah warung kopi"></textarea>
            </div>
            
            <!-- Actions -->
            <div class="qs-actions">
                <button type="button" class="qs-btn qs-btn-cancel" id="btnCancelQuickSave">Batal</button>
                <button type="button" class="qs-btn qs-btn-save" id="btnQuickSave">Konfirmasi</button>
            </div>
        </div>
    </div>

    <!-- Confirmation Popup -->
    <div class="confirm-popup" id="confirmPopup">
        <div class="confirm-card">
            <div class="confirm-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <h3 class="confirm-title">Hapus Alamat?</h3>
            <p class="confirm-message">Alamat yang dihapus tidak dapat dikembalikan lagi.</p>
            <div class="confirm-actions">
                <button type="button" class="confirm-btn confirm-btn-cancel" id="confirmCancel">Batal</button>
                <button type="button" class="confirm-btn confirm-btn-delete" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Service selection with collapse
    const serviceCards = document.querySelectorAll('#serviceGrid .selection-card');
    const serviceGrid = document.getElementById('serviceGrid');
    const serviceSelectedDisplay = document.getElementById('serviceSelectedDisplay');
    const serviceSelectedText = document.getElementById('serviceSelectedText');

    serviceCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove selected from all
            serviceCards.forEach(c => c.classList.remove('selected'));
            
            // Add selected to clicked
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;

            // Get selected service info
            const serviceName = radio.dataset.name;
            const servicePrice = radio.dataset.price;
            const serviceUnit = radio.dataset.unit;
            
            // Update display
            serviceSelectedText.textContent = `${serviceName} (Rp ${parseInt(servicePrice).toLocaleString('id-ID')}/${serviceUnit})`;
            
            // Collapse the grid
            serviceGrid.classList.add('collapsed');
            serviceSelectedDisplay.classList.add('active');
        });
    });

    // Toggle service grid
    serviceSelectedDisplay.addEventListener('click', function() {
        serviceGrid.classList.toggle('collapsed');
    });

    // Time slot selection with collapse
    const timeCards = document.querySelectorAll('#timeGrid .selection-card');
    const timeGrid = document.getElementById('timeGrid');
    const timeSelectedDisplay = document.getElementById('timeSelectedDisplay');
    const timeSelectedText = document.getElementById('timeSelectedText');

    timeCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove selected from all
            timeCards.forEach(c => c.classList.remove('selected'));
            
            // Add selected to clicked
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;

            // Get selected time info
            const timeText = this.querySelector('.selection-text').textContent;
            const timePeriod = this.querySelector('.selection-subtext').textContent;
            
            // Update display
            timeSelectedText.textContent = `${timeText} (${timePeriod})`;
            
            // Collapse the grid
            timeGrid.classList.add('collapsed');
            timeSelectedDisplay.classList.add('active');
        });
    });

    // Toggle time grid
    timeSelectedDisplay.addEventListener('click', function() {
        timeGrid.classList.toggle('collapsed');
    });

    // Address modal
    const btnChangeAddress = document.getElementById('btnChangeAddress');
    const addressModal = document.getElementById('addressModal');
    const addressOptions = document.querySelectorAll('.address-option');

    btnChangeAddress.addEventListener('click', function() {
        addressModal.classList.add('active');
    });

    // Close modal when clicking outside
    addressModal.addEventListener('click', function(e) {
        if (e.target === addressModal) {
            addressModal.classList.remove('active');
        }
    });

    // Address selection
    addressOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected from all
            addressOptions.forEach(opt => opt.classList.remove('selected'));
            
            // Add selected to clicked
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;

            // Update display
            const label = radio.dataset.label;
            const address = radio.dataset.address;
            const city = radio.dataset.city;
            const postal = radio.dataset.postal;
            const isDefault = radio.dataset.default === 'true';

            document.getElementById('displayAddressLabel').textContent = label;
            document.getElementById('displayAddressText').textContent = address;
            document.getElementById('displayAddressDetail').textContent = `${city}, ${postal}`;
            document.getElementById('selected_address_id').value = radio.value;

            // Update default badge
            const addressHeader = document.querySelector('#selectedAddressDisplay .address-header');
            const existingBadge = addressHeader.querySelector('.address-default');
            if (existingBadge) {
                existingBadge.remove();
            }
            if (isDefault) {
                const badge = document.createElement('span');
                badge.className = 'address-default';
                badge.textContent = '• Default';
                addressHeader.querySelector('.address-label-tag').appendChild(badge);
            }

            // Close modal
            setTimeout(() => {
                addressModal.classList.remove('active');
            }, 300);
        });
    });

    // Nominatim Address Search with Autocomplete
    const addressSearchInput = document.getElementById('addressSearchInput');
    const searchResultsDropdown = document.getElementById('searchResultsDropdown');
    let searchTimeout;
    
    if (addressSearchInput) {
        addressSearchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 3) {
                hideSearchResults();
                return;
            }
            
            // Show loading
            searchResultsDropdown.innerHTML = '<div class="search-loading"><i class="fa-solid fa-spinner fa-spin"></i> Mencari...</div>';
            searchResultsDropdown.classList.add('active');
            
            // Debounce search
            searchTimeout = setTimeout(() => {
                searchNominatim(query);
            }, 500);
        });

        // Clear search when modal opens
        btnChangeAddress.addEventListener('click', function() {
            addressSearchInput.value = '';
            hideSearchResults();
        });
    }

    function searchNominatim(query) {
        // Nominatim API - limit to Indonesia
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=5&addressdetails=1`;
        
        fetch(url, {
            headers: {
                'User-Agent': 'LaundrySystem/1.0'
            }
        })
        .then(response => response.json())
        .then(results => {
            if (results.length === 0) {
                searchResultsDropdown.innerHTML = '<div class="search-no-results">Tidak ada hasil ditemukan</div>';
                return;
            }
            
            // Build results HTML
            let html = '';
            results.forEach((result, index) => {
                const displayName = result.display_name;
                const road = result.address.road || result.address.neighbourhood || '';
                const city = result.address.city || result.address.town || result.address.village || '';
                
                html += `
                    <div class="search-result-item" data-index="${index}">
                        <i class="fa-solid fa-location-dot search-result-icon"></i>
                        <div class="search-result-text">
                            <div class="search-result-name">${road || city || 'Lokasi'}</div>
                            <div class="search-result-detail">${displayName}</div>
                        </div>
                    </div>
                `;
            });
            
            searchResultsDropdown.innerHTML = html;
            
            // Store results globally for click handling
            window.searchResults = results;
            
            // Add click events
            document.querySelectorAll('.search-result-item').forEach(item => {
                item.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    const result = window.searchResults[index];
                    selectSearchResult(result.lat, result.lon, result.display_name, result.address);
                });
            });
        })
        .catch(error => {
            console.error('Nominatim search error:', error);
            searchResultsDropdown.innerHTML = '<div class="search-no-results">Terjadi kesalahan. Coba lagi.</div>';
        });
    }

    function hideSearchResults() {
        searchResultsDropdown.classList.remove('active');
        searchResultsDropdown.innerHTML = '';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!addressSearchInput?.contains(e.target) && !searchResultsDropdown?.contains(e.target)) {
            hideSearchResults();
        }
    });

    // Select search result and show quick save form
    function selectSearchResult(lat, lon, displayName, addressObj) {
        // Hide search results
        hideSearchResults();
        
        // Fill hidden fields
        document.getElementById('qs_lat').value = lat;
        document.getElementById('qs_lng').value = lon;
        document.getElementById('qs_address').value = displayName;
        document.getElementById('qs_city').value = addressObj.city || addressObj.town || addressObj.village || '';
        document.getElementById('qs_district').value = addressObj.suburb || addressObj.neighbourhood || '';
        document.getElementById('qs_province').value = addressObj.state || '';
        document.getElementById('qs_postal').value = addressObj.postcode || '';
        
        // Display address
        document.getElementById('qs_address_display').textContent = displayName;
        
        // Show quick save form
        document.getElementById('quickSaveOverlay').classList.add('active');
    }

    // Cancel quick save
    function cancelQuickSave() {
        document.getElementById('quickSaveOverlay').classList.remove('active');
        
        // Clear form
        document.getElementById('qs_detail').value = '';
        document.getElementById('qs_notes').value = '';
        
        // Reset label to Rumah
        document.querySelector('input[name="qs_label"][value="Rumah"]').checked = true;
    }

    // Attach event listeners to quick save buttons
    const btnCancelQuickSave = document.getElementById('btnCancelQuickSave');
    const btnQuickSave = document.getElementById('btnQuickSave');
    const quickSaveOverlay = document.getElementById('quickSaveOverlay');
    
    if (btnCancelQuickSave) {
        btnCancelQuickSave.addEventListener('click', cancelQuickSave);
    }
    
    if (btnQuickSave) {
        btnQuickSave.addEventListener('click', saveQuickAddress);
    }

    // Close overlay when clicking outside the form
    if (quickSaveOverlay) {
        quickSaveOverlay.addEventListener('click', function(e) {
            if (e.target === quickSaveOverlay) {
                cancelQuickSave();
            }
        });
    }

    // Save quick address via AJAX
    function saveQuickAddress() {
        const btnSave = document.getElementById('btnQuickSave');
        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        
        const data = {
            address: document.getElementById('qs_address').value,
            latitude: document.getElementById('qs_lat').value,
            longitude: document.getElementById('qs_lng').value,
            city: document.getElementById('qs_city').value,
            district: document.getElementById('qs_district').value,
            province: document.getElementById('qs_province').value,
            postal_code: document.getElementById('qs_postal').value,
            label: document.querySelector('input[name="qs_label"]:checked').value,
            recipient_name: document.getElementById('qs_name').value,
            phone: document.getElementById('qs_phone').value,
            notes: (document.getElementById('qs_detail').value ? document.getElementById('qs_detail').value + '. ' : '') + 
                   document.getElementById('qs_notes').value,
            _token: document.querySelector('meta[name="csrf-token"]').content
        };
        
        fetch('{{ route("customer.addresses.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': data._token
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success || result.address) {
                const newAddress = result.address;
                
                // Add new address card to grid
                addNewAddressCard(newAddress);
                
                // Select the new address
                selectNewAddress(newAddress.id);
                
                // Close quick save form
                cancelQuickSave();
                
                // Close address modal
                setTimeout(() => {
                    addressModal.classList.remove('active');
                }, 300);
                
                // Show success toast
                showToast('Alamat berhasil ditambahkan!', 'success');
            } else {
                throw new Error(result.message || 'Gagal menyimpan alamat');
            }
        })
        .catch(error => {
            console.error('Save address error:', error);
            showToast('Gagal menyimpan alamat. Coba lagi.', 'error');
        })
        .finally(() => {
            btnSave.disabled = false;
            btnSave.textContent = 'Konfirmasi';
        });
    }

    // Add new address card to grid
    function addNewAddressCard(address) {
        const grid = document.querySelector('.address-grid');
        const cardHTML = `
            <label class="address-option" data-address-id="${address.id}" style="position: relative;">
                <input type="radio" name="address_modal" value="${address.id}" 
                       data-label="${address.label}"
                       data-address="${address.address}"
                       data-city="${address.city}"
                       data-postal="${address.postal_code}"
                       data-default="false">
                
                <button type="button" 
                        class="btn-delete-address" 
                        onclick="deleteAddress(event, ${address.id})"
                        title="Hapus alamat">
                    <i class="fa-solid fa-trash"></i>
                </button>

                <div class="address-header">
                    <div class="address-label-tag">
                        <i class="fa-solid fa-location-dot"></i>
                        ${address.label}
                    </div>
                </div>
                <div class="address-text">${address.address}</div>
                <div class="address-detail">${address.city}, ${address.postal_code}</div>
            </label>
        `;
        
        grid.insertAdjacentHTML('beforeend', cardHTML);
        
        // Add click event to new card
        const newCard = grid.lastElementChild;
        newCard.addEventListener('click', function() {
            document.querySelectorAll('.address-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    }

    // Select new address
    function selectNewAddress(addressId) {
        const radio = document.querySelector(`input[name="address_modal"][value="${addressId}"]`);
        if (radio) {
            radio.checked = true;
            const card = radio.closest('.address-option');
            card.classList.add('selected');
            
            // Update display
            const label = radio.dataset.label;
            const address = radio.dataset.address;
            const city = radio.dataset.city;
            const postal = radio.dataset.postal;
            
            document.getElementById('displayAddressLabel').textContent = label;
            document.getElementById('displayAddressText').textContent = address;
            document.getElementById('displayAddressDetail').textContent = `${city}, ${postal}`;
            document.getElementById('selected_address_id').value = addressId;
        }
    }

    // Add address button handler - Save form state before redirect
    const btnAddAddress = document.getElementById('btnAddAddressModal');
    if (btnAddAddress) {
        btnAddAddress.addEventListener('click', function() {
            // Save current form state to sessionStorage
            const formData = {
                service_id: document.querySelector('input[name="service_id"]:checked')?.value,
                pickup_date: document.getElementById('pickup_date').value,
                pickup_time: document.querySelector('input[name="pickup_time"]:checked')?.value,
                notes: document.querySelector('textarea[name="notes"]').value
            };
            
            sessionStorage.setItem('order_form_data', JSON.stringify(formData));
            
            // Redirect to add address page
            window.location.href = '{{ route("customer.addresses.create") }}?return_to=create_order';
        });
    }

    // Restore form state if returning from add address
    const savedFormData = sessionStorage.getItem('order_form_data');
    if (savedFormData) {
        try {
            const formData = JSON.parse(savedFormData);
            
            // Restore service
            if (formData.service_id) {
                const serviceRadio = document.querySelector(`input[name="service_id"][value="${formData.service_id}"]`);
                if (serviceRadio) {
                    serviceRadio.closest('.selection-card').click();
                }
            }
            
            // Restore pickup date
            if (formData.pickup_date) {
                document.getElementById('pickup_date').value = formData.pickup_date;
            }
            
            // Restore pickup time
            if (formData.pickup_time) {
                const timeRadio = document.querySelector(`input[name="pickup_time"][value="${formData.pickup_time}"]`);
                if (timeRadio) {
                    timeRadio.closest('.selection-card').click();
                }
            }
            
            // Restore notes
            if (formData.notes) {
                document.querySelector('textarea[name="notes"]').value = formData.notes;
            }
            
            // Clear saved data
            sessionStorage.removeItem('order_form_data');
        } catch (e) {
            console.error('Error restoring form data:', e);
        }
    }

    // Auto-open address modal if returning from add address
    @if(session('open_address_modal'))
    setTimeout(() => {
        const addressModal = document.getElementById('addressModal');
        if (addressModal) {
            addressModal.classList.add('active');
        }
    }, 500);
    @endif

    // Form validation
    const form = document.getElementById('orderForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all required fields
        const serviceId = document.querySelector('input[name="service_id"]:checked');
        const pickupDate = document.getElementById('pickup_date').value;
        const pickupTime = document.querySelector('input[name="pickup_time"]:checked');
        const addressId = document.getElementById('selected_address_id').value;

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
});

// Toggle address menu dropdown
function toggleAddressMenu(event, addressId) {
    event.stopPropagation();
    event.preventDefault();
    
    const menu = document.getElementById(`addressMenu${addressId}`);
    const allMenus = document.querySelectorAll('.address-menu-dropdown');
    
    // Close all other menus
    allMenus.forEach(m => {
        if (m.id !== `addressMenu${addressId}`) {
            m.classList.remove('active');
        }
    });
    
    // Toggle current menu
    menu.classList.toggle('active');
}

// Close menus when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.btn-address-menu') && !e.target.closest('.address-menu-dropdown')) {
        document.querySelectorAll('.address-menu-dropdown').forEach(menu => {
            menu.classList.remove('active');
        });
    }
});

// Edit address function - Save form state before redirect
function editAddress(event, addressId) {
    event.stopPropagation();
    event.preventDefault();
    
    // Save current form state to sessionStorage
    const formData = {
        service_id: document.querySelector('input[name="service_id"]:checked')?.value,
        pickup_date: document.getElementById('pickup_date').value,
        pickup_time: document.querySelector('input[name="pickup_time"]:checked')?.value,
        notes: document.querySelector('textarea[name="notes"]').value
    };
    
    sessionStorage.setItem('order_form_data', JSON.stringify(formData));
    
    // Redirect to edit page with return_to parameter
    window.location.href = `/customer/addresses/${addressId}/edit?return_to=create_order`;
}

// Delete address function with AJAX and custom confirmation
let pendingDeleteAddressId = null;
let pendingDeleteButton = null;

function deleteAddress(event, addressId) {
    event.stopPropagation();
    event.preventDefault();
    
    // Store the address ID and button for later
    pendingDeleteAddressId = addressId;
    pendingDeleteButton = event.currentTarget;
    
    // Show confirmation popup
    const confirmPopup = document.getElementById('confirmPopup');
    confirmPopup.classList.add('active');
}

// Confirmation popup handlers
document.getElementById('confirmCancel').addEventListener('click', function() {
    const confirmPopup = document.getElementById('confirmPopup');
    confirmPopup.classList.remove('active');
    pendingDeleteAddressId = null;
    pendingDeleteButton = null;
});

document.getElementById('confirmDelete').addEventListener('click', function() {
    const confirmPopup = document.getElementById('confirmPopup');
    confirmPopup.classList.remove('active');
    
    if (!pendingDeleteAddressId || !pendingDeleteButton) return;
    
    const addressId = pendingDeleteAddressId;
    const deleteBtn = pendingDeleteButton;
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                      document.querySelector('input[name="_token"]').value;
    
    // Show loading on delete button
    const originalHTML = deleteBtn.innerHTML;
    deleteBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    deleteBtn.disabled = true;
    
    // Send AJAX request
    fetch(`/customer/addresses/${addressId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove address card from DOM
            const addressCard = deleteBtn.closest('.address-option');
            addressCard.style.opacity = '0';
            addressCard.style.transform = 'scale(0.9)';
            addressCard.style.transition = 'all 0.3s ease';
            
            setTimeout(() => {
                addressCard.remove();
                
                // Check if this was the selected address
                const selectedAddressId = document.getElementById('selected_address_id').value;
                if (selectedAddressId == addressId) {
                    // Select first remaining address if any
                    const firstAddress = document.querySelector('.address-option input[type="radio"]');
                    if (firstAddress) {
                        firstAddress.click();
                    }
                }
            }, 300);
            
            // Show success toast
            showToast('Alamat berhasil dihapus', 'success');
        } else {
            // Restore button
            deleteBtn.innerHTML = originalHTML;
            deleteBtn.disabled = false;
            
            // Show error toast
            showToast(data.message || 'Gagal menghapus alamat', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Restore button
        deleteBtn.innerHTML = originalHTML;
        deleteBtn.disabled = false;
        
        // Show error toast
        showToast('Terjadi kesalahan saat menghapus alamat', 'error');
    });
    
    // Reset pending variables
    pendingDeleteAddressId = null;
    pendingDeleteButton = null;
});

// Show toast notification
function showToast(message, type = 'success') {
    // Remove existing toast if any
    const existingToast = document.querySelector('.toast');
    if (existingToast) {
        existingToast.remove();
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark';
    
    toast.innerHTML = `
        <i class="fa-solid ${icon} toast-icon"></i>
        <span class="toast-message">${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
@endpush
@endsection
