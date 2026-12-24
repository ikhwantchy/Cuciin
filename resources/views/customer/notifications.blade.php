@extends('layouts.customer')

@section('page-title', 'Notifikasi')

@push('styles')
<style>
    /* Match create order background */
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    /* Notification Container - Match create order style */
    .notification-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header - Match create order section style */
    .inbox-header {
        background: white;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        border-radius: 0;
    }

    .btn-back {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #1a1a1a;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .inbox-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Mark All Read Button - Match create order button style */
    .mark-all-container {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
        border-radius: 12px;
    }

    .btn-mark-all {
        background: transparent;
        color: #047857;
        border: 1.5px solid #047857;
        padding: 0.625rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-mark-all:hover {
        background: #047857;
        color: white;
    }

    /* Notifications List */
    .notifications-list {
        background: #f8f9fa;
        padding: 0;
    }

    /* Notification Card - Match create order form-section style */
    .notification-card {
        background: white;
        margin-bottom: 0.75rem;
        padding: 1rem;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }

    .notification-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .notification-card:active {
        transform: scale(0.98);
    }

    .notification-card.unread {
        background: #d1fae5;
        border-left: 3px solid #047857;
    }

    .notification-content {
        display: flex;
        gap: 0.875rem;
        align-items: flex-start;
    }

    /* Icon - Match create order icon style */
    .notification-icon-wrapper {
        flex-shrink: 0;
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    /* Icon color variations */
    .notification-icon.red {
        background: #ff4d4d;
        color: white;
    }

    .notification-icon.blue {
        background: #047857;
        color: white;
    }

    .notification-icon.green {
        background: #00aa13;
        color: white;
    }

    .notification-icon.orange {
        background: #ff8800;
        color: white;
    }

    .notification-icon.purple {
        background: #9333ea;
        color: white;
    }

    .notification-icon.cyan {
        background: #0f766e;
        color: white;
    }

    /* Content area - Match create order typography */
    .notification-body {
        flex: 1;
        min-width: 0;
    }

    .notification-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.375rem;
    }

    .notification-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.4;
    }

    .notification-time {
        font-size: 0.75rem;
        color: #757575;
        white-space: nowrap;
        margin-left: 0.5rem;
    }

    .notification-message {
        font-size: 0.875rem;
        color: #424242;
        line-height: 1.5;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Unread indicator dot */
    .unread-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #047857;
        position: absolute;
        top: 1rem;
        right: 1rem;
    }

    /* Banner/Image inside notification - Match create order image style */
    .notification-banner {
        margin-top: 0.75rem;
        border-radius: 8px;
        overflow: hidden;
    }

    .notification-banner img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Action button - Match create order button style */
    .notification-action {
        margin-top: 0.75rem;
    }

    .btn-notification-detail {
        background: #047857;
        color: white;
        border: none;
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
    }

    .btn-notification-detail:hover {
        background: #064e3b;
    }

    /* Empty State - Match create order empty state */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        background: white;
        border-radius: 12px;
    }

    .empty-state-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 1rem;
        background: #f5f5f5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: #9ca3af;
    }

    .empty-state-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0;
    }

    /* Pagination - Match create order style */
    .pagination-container {
        background: white;
        padding: 1rem;
        border-radius: 12px;
        margin-top: 0.75rem;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .inbox-header {
            padding: 0.875rem;
        }

        .mark-all-container {
            padding: 0.875rem;
        }

        .notification-card {
            padding: 0.875rem;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
        }

        .notification-title {
            font-size: 0.875rem;
        }

        .notification-message {
            font-size: 0.8125rem;
        }

        .unread-dot {
            top: 0.875rem;
            right: 0.875rem;
        }
    }
</style>
@endpush

@section('content')
<div class="notification-container">
    <!-- Header -->
    <div class="inbox-header">
        <button class="btn-back" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="inbox-title">Inbox</h1>
    </div>

    <!-- Mark All Read Button -->
    @if($unreadCount > 0)
    <div class="mark-all-container">
        <form action="{{ route('customer.notifications.read-all') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-mark-all">
                <i class="fas fa-check-double"></i>
                Tandai Semua Dibaca
            </button>
        </form>
    </div>
    @endif

    <!-- Notifications List -->
    <div class="notifications-list">
        @forelse($notifications as $notification)
        <div class="notification-card {{ !$notification->is_read ? 'unread' : '' }}" 
             onclick="markAsRead({{ $notification->id }}, '{{ $notification->link }}')">
            
            <div class="notification-content">
                <!-- Icon -->
                <div class="notification-icon-wrapper">
                    <div class="notification-icon {{ $notification->color_class }}">
                        <i class="fas {{ $notification->icon_class }}"></i>
                    </div>
                </div>

                <!-- Content -->
                <div class="notification-body">
                    <div class="notification-header-row">
                        <h3 class="notification-title">{{ $notification->title }}</h3>
                        <span class="notification-time">{{ $notification->created_at->format('d M, h:i A') }}</span>
                    </div>
                    <p class="notification-message">{{ $notification->message }}</p>

                    <!-- Optional: Banner/Image -->
                    @if(isset($notification->image_url))
                    <div class="notification-banner">
                        <img src="{{ $notification->image_url }}" alt="Notification Banner">
                    </div>
                    @endif

                    <!-- Optional: Action Button -->
                    @if($notification->link)
                    <div class="notification-action">
                        <button class="btn-notification-detail">Lihat Detail</button>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Unread Dot -->
            @if(!$notification->is_read)
            <div class="unread-dot"></div>
            @endif
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-bell-slash"></i>
            </div>
            <h3 class="empty-state-title">Tidak Ada Notifikasi</h3>
            <p class="empty-state-text">Anda belum memiliki notifikasi saat ini</p>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($notifications->hasPages())
        <div class="pagination-container">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function markAsRead(notificationId, link) {
        fetch(`/customer/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(() => {
            if (link) {
                window.location.href = link;
            } else {
                location.reload();
            }
        });
    }
</script>
@endsection
