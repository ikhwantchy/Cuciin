@extends('layouts.admin')

@section('title', 'Notifikasi')

@section('content')
{{-- Page Header --}}
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fa-solid fa-bell"></i> Push Notification
            </h1>
            <p class="page-subtitle">Kelola notifikasi yang dikirim ke pengguna</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createNotificationModal" style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border: none; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.3);">
            <i class="fa-solid fa-plus"></i> Add Push Notification
        </button>
    </div>
</div>

{{-- Notifications Table --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <tr>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">ID</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">Title Name</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">Recipients</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">Active from</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">Active to</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem;">Status</th>
                    <th style="padding: 16px; font-weight: 600; color: #64748b; font-size: 0.875rem; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications ?? [] as $notification)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 16px;">
                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">#{{ $notification->id }}</span>
                    </td>
                    <td style="padding: 16px;">
                        <div class="d-flex align-items-center gap-2">
                            @if($notification->icon)
                                <i class="fa-solid {{ $notification->icon }}" style="color: #047857;"></i>
                            @endif
                            <span style="font-weight: 500; color: #1e293b;">{{ $notification->title }}</span>
                        </div>
                    </td>
                    <td style="padding: 16px;">
                        <span class="badge" style="background: #d1fae5; color: #0f766e; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                            {{ $notification->recipient_count }} users
                        </span>
                    </td>
                    <td style="padding: 16px;">
                        <span style="color: #64748b; font-size: 0.875rem;">{{ $notification->created_at->format('d M, Y') }}</span>
                    </td>
                    <td style="padding: 16px;">
                        <span style="color: #64748b; font-size: 0.875rem;">{{ $notification->created_at->addDays(30)->format('d M, Y') }}</span>
                    </td>
                    <td style="padding: 16px;">
                        @if($notification->type === 'promo')
                            <span class="badge" style="background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">Active</span>
                        @else
                            <span class="badge" style="background: #fed7aa; color: #9a3412; padding: 6px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">Inactive</span>
                        @endif
                    </td>
                    <td style="padding: 16px; text-align: center;">
                        <button type="button" class="btn btn-sm" style="background: transparent; border: none; color: #64748b;" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-eye me-2"></i> View</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-edit me-2"></i> Edit</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#"><i class="fa-solid fa-trash me-2"></i> Delete</a></li>
                        </ul>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fa-solid fa-bell-slash" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                        <p class="text-muted mb-0">Belum ada notifikasi yang dikirim</p>
                        <button type="button" class="btn btn-primary btn-sm mt-3" data-bs-toggle="modal" data-bs-target="#createNotificationModal">
                            <i class="fa-solid fa-plus"></i> Kirim Notifikasi Pertama
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Create Notification Modal --}}
<div class="modal fade" id="createNotificationModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);">
            {{-- Modal Header --}}
            <div class="modal-header" style="border-bottom: 2px solid #f1f5f9; padding: 24px;">
                <h5 class="modal-title fw-bold" style="color: #1e293b;">
                    <i class="fa-solid fa-bell text-primary"></i> Add push notification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body" style="padding: 24px;">
                <form action="{{ route('admin.notifications.store') }}" method="POST" id="notificationForm">
                    @csrf
                    
                    {{-- Title --}}
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">Title</label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title') }}" 
                               required 
                               placeholder="Type here"
                               style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- User Group & Country --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="target" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">User Group</label>
                            <select name="target" 
                                    id="target" 
                                    class="form-control @error('target') is-invalid @enderror" 
                                    required
                                    style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                                <option value="">Select user group</option>
                                <option value="customers" {{ old('target') == 'customers' ? 'selected' : '' }}>Customer Saja</option>
                                <option value="all" {{ old('target') == 'all' ? 'selected' : '' }}>Semua Pengguna</option>
                            </select>
                            @error('target')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">Country</label>
                            <select name="type" 
                                    id="type" 
                                    class="form-control @error('type') is-invalid @enderror" 
                                    required
                                    style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                                <option value="">Country</option>
                                <option value="promo" {{ old('type') == 'promo' ? 'selected' : '' }}>Promo</option>
                                <option value="system" {{ old('type') == 'system' ? 'selected' : '' }}>System</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- City --}}
                    <div class="mb-4">
                        <label for="icon" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">City</label>
                        <input type="text" 
                               name="icon" 
                               id="icon" 
                               class="form-control @error('icon') is-invalid @enderror" 
                               value="{{ old('icon') }}" 
                               placeholder="fa-gift (Font Awesome icon)"
                               style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Active from & until --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="active_from" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">Active from</label>
                            <input type="date" 
                                   name="active_from" 
                                   id="active_from" 
                                   class="form-control" 
                                   value="{{ old('active_from', date('Y-m-d')) }}"
                                   style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                        </div>
                        <div class="col-md-6">
                            <label for="active_until" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">Active until</label>
                            <input type="date" 
                                   name="active_until" 
                                   id="active_until" 
                                   class="form-control" 
                                   value="{{ old('active_until', date('Y-m-d', strtotime('+30 days'))) }}"
                                   style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px;">
                        </div>
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label for="message" class="form-label fw-semibold" style="color: #475569; font-size: 0.875rem;">Message</label>
                        <textarea name="message" 
                                  id="message" 
                                  rows="4" 
                                  class="form-control @error('message') is-invalid @enderror" 
                                  required 
                                  placeholder="Message"
                                  style="border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px; resize: vertical;">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Preview --}}
                    <div class="p-3 mb-4" style="background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem; flex-shrink: 0;">
                                <i class="fa-solid fa-gift" id="preview-icon"></i>
                            </div>
                            <div style="flex: 1;">
                                <h6 style="margin: 0; font-weight: 600; font-size: 0.95rem; color: #1e293b;" id="preview-title">Notification Title</h6>
                                <p style="margin: 0; font-size: 0.85rem; color: #64748b; margin-top: 4px;" id="preview-message">Message preview...</p>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 10px 24px;">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 10px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border: none;">
                            <i class="fa-solid fa-paper-plane"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Live preview
    document.getElementById('title').addEventListener('input', function() {
        document.getElementById('preview-title').textContent = this.value || 'Notification Title';
    });
    
    document.getElementById('message').addEventListener('input', function() {
        document.getElementById('preview-message').textContent = this.value || 'Message preview...';
    });
    
    document.getElementById('icon').addEventListener('input', function() {
        const iconClass = this.value || 'fa-gift';
        document.getElementById('preview-icon').className = 'fa-solid ' + iconClass;
    });
</script>
@endpush
@endsection
