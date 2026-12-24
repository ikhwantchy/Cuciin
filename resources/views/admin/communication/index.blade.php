@extends('layouts.admin')

@section('title', 'Communication Center')

@section('content')
{{-- Single Card Container --}}
<div class="admin-card" style="padding: 0; overflow: hidden;">
    {{-- Header Section (inside card) --}}
    <div style="padding: 24px 24px 20px 24px; border-bottom: 1px solid #f1f5f9;">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <h2 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #1e293b;">Communication Center</h2>
                <p style="margin: 0; font-size: 0.875rem; color: #64748b;">Kelola chat dan notifikasi dalam satu tempat</p>
            </div>
        </div>
    </div>

    {{-- Tab Pills (inside card) --}}
    <div style="padding: 0 24px; background: white;">
        <div class="d-flex gap-2" style="padding-top: 16px;">
            <button class="tab-pill active" data-tab="chat" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; border-radius: 8px; background: #047857; color: white; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-comments"></i>
                Live Chat
                <span class="badge" style="background: rgba(255, 255, 255, 0.25); color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; min-width: 20px; text-align: center;" id="chat-badge">0</span>
            </button>
            <button class="tab-pill" data-tab="notifications" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; border-radius: 8px; background: #f1f5f9; color: #64748b; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-bell"></i>
                Push Notifications
                <span class="badge" style="background: #e2e8f0; color: #64748b; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; min-width: 20px; text-align: center;" id="notif-badge">{{ $notifications->count() }}</span>
            </button>
        </div>
    </div>

    {{-- Tab Content --}}
    <div class="tab-content-wrapper">
        {{-- Live Chat Panel --}}
        <div class="tab-content-panel active" id="chat-content">
            <div style="padding: 20px 24px 24px 24px; border-top: 1px solid #f1f5f9;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-comments" style="color: #047857; font-size: 1.1rem;"></i>
                    <h5 style="margin: 0; font-weight: 600; font-size: 1rem; color: #1e293b;">Live Chat</h5>
                </div>
                <p style="margin: 0 0 20px 0; font-size: 0.875rem; color: #64748b;">Kelola percakapan dengan customer secara real-time</p>
                
                @include('admin.partials.live-chat-content')
            </div>
        </div>

        {{-- Notifications Panel --}}
        <div class="tab-content-panel" id="notifications-content" style="display: none;">
            <div style="padding: 20px 24px 24px 24px; border-top: 1px solid #f1f5f9;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-bell" style="color: #047857; font-size: 1.1rem;"></i>
                    <h5 style="margin: 0; font-weight: 600; font-size: 1rem; color: #1e293b;">Push Notifications</h5>
                </div>
                <p style="margin: 0 0 20px 0; font-size: 0.875rem; color: #64748b;">Kirim notifikasi ke pengguna aplikasi</p>
                
                @include('admin.partials.notifications-content')
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .tab-pill.active {
        background: #047857 !important;
        color: white !important;
        box-shadow: 0 2px 8px rgba(4, 120, 87, 0.3) !important;
        border-color: transparent !important;
    }
    
    .tab-pill.active .badge {
        background: rgba(255, 255, 255, 0.25) !important;
        color: white !important;
    }
    
    .tab-pill:not(.active):hover {
        background: #d1fae5 !important;
        border-color: #047857 !important;
        color: #047857 !important;
    }
    
    .tab-content-panel {
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/admin-live-chat.js') }}"></script>
<script>
    // Tab switching
    document.querySelectorAll('.tab-pill').forEach(button => {
        button.addEventListener('click', function() {
            const tab = this.dataset.tab;
            
            // Update buttons
            document.querySelectorAll('.tab-pill').forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = '#f1f5f9';
                btn.style.color = '#64748b';
                const badge = btn.querySelector('.badge');
                if (badge) {
                    badge.style.background = '#e2e8f0';
                    badge.style.color = '#64748b';
                }
            });
            
            this.classList.add('active');
            this.style.background = '#047857';
            this.style.color = 'white';
            const activeBadge = this.querySelector('.badge');
            if (activeBadge) {
                activeBadge.style.background = 'rgba(255, 255, 255, 0.25)';
                activeBadge.style.color = 'white';
            }
            
            // Update content
            document.querySelectorAll('.tab-content-panel').forEach(panel => {
                panel.style.display = 'none';
                panel.classList.remove('active');
            });
            
            const targetPanel = document.getElementById(tab + '-content');
            if (targetPanel) {
                targetPanel.style.display = 'block';
                targetPanel.classList.add('active');
            }
        });
    });
</script>
@endpush
@endsection
