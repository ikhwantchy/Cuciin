@extends('layouts.admin')

@section('content')
<div class="admin-header">
    <h1>Banner Promo</h1>
    <a href="{{ route('admin.promo-banners.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Banner
    </a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Preview</th>
                <th>Title</th>
                <th>CTA</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($banners as $banner)
            <tr>
                <td>
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" 
                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;">
                </td>
                <td>
                    <strong>{{ $banner->title }}</strong><br>
                    <small class="text-muted">{{ Str::limit($banner->description, 50) }}</small>
                </td>
                <td>
                    @if($banner->cta_text)
                        {{ $banner->cta_text }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $banner->sort_order }}</td>
                <td>
                    <form action="{{ route('admin.promo-banners.toggle', $banner) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="badge {{ $banner->is_active ? 'badge-success' : 'badge-secondary' }}" 
                                style="border: none; cursor: pointer;">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </form>
                </td>
                <td>
                    <a href="{{ route('admin.promo-banners.edit', $banner) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.promo-banners.destroy', $banner) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Yakin ingin menghapus banner ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada banner promo</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="mt-3">
        {{ $banners->links() }}
    </div>
</div>
@endsection
