@extends('layouts.admin')

@section('title', 'Live Chat')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fa-solid fa-comments"></i> Live Chat
    </h1>
    <p class="page-subtitle">Kelola percakapan dengan customer</p>
</div>

<div style="display: grid; grid-template-columns: 380px 1fr; gap: 0; height: 700px; background: #f8fafc; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">
    <!-- Conversations List (Left Panel) -->
    <div style="background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; overflow: hidden;">
        <div style="padding: 20px; border-bottom: 1px solid #e2e8f0;">
            <h3 style="margin: 0 0 16px 0; font-size: 18px; font-weight: 600; color: #1e293b;">Percakapan</h3>
            <div style="display: flex; gap: 8px;">
                <button class="filter-btn active" data-status="all" style="flex: 1; padding: 8px 12px; border: 1px solid #047857; background: #047857; color: white; border-radius: 8px; font-size: 13px; cursor: pointer;">
                    Semua <span id="count-all">0</span>
                </button>
                <button class="filter-btn" data-status="waiting_admin" style="flex: 1; padding: 8px 12px; border: 1px solid #e2e8f0; background: white; border-radius: 8px; font-size: 13px; cursor: pointer;">
                    Menunggu <span id="count-waiting">0</span>
                </button>
            </div>
        </div>

        <div id="conversations-list" style="flex: 1; overflow-y: auto;">
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 20px; color: #94a3b8;">
                <i class="fa-solid fa-spinner fa-spin" style="font-size: 3rem; margin-bottom: 12px;"></i>
                <p>Memuat percakapan...</p>
            </div>
        </div>
    </div>

    <!-- Chat Detail (Right Panel) -->
    <div style="display: flex; flex-direction: column; background: #f8fafc; overflow: hidden;">
        <div id="chat-empty" style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8;">
            <i class="fa-solid fa-comments" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
            <h3 style="margin: 0 0 8px 0; color: #64748b;">Pilih Percakapan</h3>
            <p style="margin: 0; font-size: 14px;">Pilih percakapan dari panel kiri untuk mulai membalas</p>
        </div>

        <div id="chat-detail" style="display: none; flex-direction: column; height: 100%;">
            <!-- Chat Header -->
            <div style="background: white; padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <h4 id="chat-user-name" style="margin: 0 0 4px 0; font-size: 16px; font-weight: 600; color: #1e293b;">-</h4>
                        <p id="chat-user-email" style="margin: 0; font-size: 13px; color: #64748b;">-</p>
                    </div>
                </div>
                <span class="badge" id="chat-status" style="padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; background: #d1fae5; color: #064e3b;">-</span>
            </div>

            <!-- Chat Messages -->
            <div id="chat-messages" style="flex: 1; overflow-y: auto; padding: 24px; background: #f8fafc;">
                <!-- Messages will be loaded here -->
            </div>

            <!-- Chat Input (ALWAYS VISIBLE) -->
            <div style="background: white; border-top: 2px solid #e2e8f0; padding: 20px 24px; flex-shrink: 0;">
                <form id="chat-reply-form" style="display: flex; gap: 12px; align-items: flex-end;">
                    @csrf
                    <input type="hidden" id="current-conversation-id">
                    <textarea 
                        id="chat-reply-input" 
                        placeholder="Ketik balasan Anda..."
                        rows="2"
                        style="flex: 1; border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 14px; resize: none; min-height: 60px; font-family: inherit; outline: none;"
                    ></textarea>
                    <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; height: 60px;">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/admin-live-chat.css') }}">
@endsection

@push('scripts')
<script src="{{ asset('js/admin-live-chat.js') }}"></script>
@endpush
