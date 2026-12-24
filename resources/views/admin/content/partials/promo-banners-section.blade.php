{{-- Banner Customer (Promo Banners) Section --}}
<div id="promo-banners-section" class="content-section {{ $activeTab == 'promo-banners' ? 'active' : '' }}" style="padding: 20px 24px 24px 24px; border-top: 1px solid #f1f5f9;">
    {{-- Section Header --}}
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="fa-solid fa-rectangle-ad" style="color: #047857; font-size: 1.1rem;"></i>
        <h5 style="margin: 0; font-weight: 600; font-size: 1rem; color: #1e293b;">Banner Promo Customer Dashboard</h5>
    </div>
    <p style="margin: 0 0 20px 0; font-size: 0.875rem; color: #64748b;">Banner yang ditampilkan di halaman utama customer</p>
    
    {{-- Add Button --}}
    <div class="mb-3 text-end">
        <button type="button" class="btn btn-primary" onclick="openPromoBannerModal()" style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border: none; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.3);">
            <i class="fa-solid fa-plus"></i> Tambah Banner
        </button>
    </div>

    @if($promoBanners->count() > 0)
        <div class="content-grid">
            @foreach($promoBanners as $banner)
                <div class="content-thumb-card">
                    <div class="content-thumb">
                        {{-- Position Badge --}}
                        <div class="position-badge">
                            <i class="fa-solid fa-hashtag"></i>
                            {{ $banner->sort_order ?? $loop->iteration }}
                        </div>
                        
                        @if($banner->image_path)
                            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}">
                        @else
                            <div class="content-thumb-empty">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif
                        <div class="content-thumb-overlay">
                            <button type="button" class="thumb-action-btn" onclick="editPromoBanner({{ $banner->id }})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('admin.promo-banners.destroy', $banner) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus banner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="thumb-action-btn thumb-action-btn--danger" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="content-thumb-info">
                        <h4 class="content-thumb-title">{{ $banner->title ?: 'Banner ' . $banner->id }}</h4>
                        
                        {{-- Description Preview --}}
                        @if($banner->description)
                            <p class="content-thumb-desc">{{ Str::limit($banner->description, 80) }}</p>
                        @endif
                        
                        <div class="content-thumb-meta">
                            <form action="{{ route('admin.promo-banners.toggle', $banner) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="badge-status {{ $banner->is_active ? 'badge-status--active' : 'badge-status--inactive' }}">
                                    {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                            <span class="content-meta-text">
                                <i class="fa-solid fa-clock"></i> {{ $banner->updated_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if($banner->cta_text || $banner->cta_link)
                            <div class="content-thumb-details">
                                @if($banner->cta_text)
                                    <div class="detail-item">
                                        <i class="fa-solid fa-hand-pointer"></i>
                                        <span>{{ $banner->cta_text }}</span>
                                    </div>
                                @endif
                                @if($banner->cta_link)
                                    <div class="detail-item">
                                        <i class="fa-solid fa-link"></i>
                                        <span>{{ Str::limit($banner->cta_link, 30) }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($promoBanners->hasPages())
            <div class="pagination-wrapper">
                {{ $promoBanners->appends(['tab' => 'promo-banners'])->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fa-solid fa-rectangle-ad"></i>
            </div>
            <h3 class="empty-state-title">Belum Ada Banner Customer</h3>
            <p class="empty-state-text">Klik Tambah Banner untuk menambahkan banner customer pertama Anda</p>
            <button type="button" class="btn-primary-action" onclick="openPromoBannerModal()">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Banner</span>
            </button>
        </div>
    @endif
</div>

{{-- Promo Banner Modal --}}
<div id="promoBannerModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="promoBannerModalTitle">Tambah Banner Customer Baru</h3>
            <button type="button" class="modal-close" onclick="closePromoBannerModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <form id="promoBannerForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="promoBannerMethod" name="_method" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="promo_banner_title" class="form-label">Judul Banner (Opsional)</label>
                    <input type="text" name="title" id="promo_banner_title" class="form-input" placeholder="Contoh: Promo Akhir Tahun">
                </div>

                <div class="form-group">
                    <label for="promo_banner_description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="promo_banner_description" rows="3" class="form-input" placeholder="Deskripsi banner"></textarea>
                </div>

                <div class="form-group">
                    <label for="promo_banner_image" class="form-label" id="promo_banner_image_label">Gambar Banner <span class="text-danger">*</span></label>
                    <input type="file" name="image_path" id="promo_banner_image" class="form-input" accept="image/*">
                    <small class="form-hint">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 1920x600px</small>
                    <div id="promo_banner_preview" class="image-preview" style="display: none;">
                        <img id="promo_banner_preview_img" src="" alt="Preview">
                    </div>
                </div>

                <div class="form-group">
                    <label for="promo_banner_cta_text" class="form-label">Teks Tombol CTA</label>
                    <input type="text" name="cta_text" id="promo_banner_cta_text" class="form-input" placeholder="Contoh: Pesan Sekarang">
                </div>

                <div class="form-group">
                    <label for="promo_banner_cta_link" class="form-label">Link CTA</label>
                    <input type="text" name="cta_link" id="promo_banner_cta_link" class="form-input" placeholder="/customer/orders/create">
                </div>

                <div class="form-group">
                    <label for="promo_banner_sort" class="form-label">Urutan Tampilan</label>
                    <input type="number" name="sort_order" id="promo_banner_sort" class="form-input" value="0" min="0">
                    <small class="form-hint">Angka kecil = tampil lebih dulu</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closePromoBannerModal()">Batal</button>
                <button type="submit" class="btn-primary" id="promoBannerSubmitBtn">
                    <span id="promoBannerSubmitText">Simpan Banner</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Promo Banner Modal Functions
function openPromoBannerModal() {
    document.getElementById('promoBannerModalTitle').textContent = 'Tambah Banner Customer Baru';
    document.getElementById('promoBannerSubmitText').textContent = 'Simpan Banner';
    document.getElementById('promoBannerForm').action = '{{ route("admin.promo-banners.store") }}';
    document.getElementById('promoBannerMethod').value = 'POST';
    document.getElementById('promo_banner_image_label').innerHTML = 'Gambar Banner <span class="text-danger">*</span>';
    document.getElementById('promo_banner_image').required = true;
    document.getElementById('promoBannerForm').reset();
    document.getElementById('promo_banner_preview').style.display = 'none';
    document.getElementById('promoBannerModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closePromoBannerModal() {
    document.getElementById('promoBannerModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function editPromoBanner(id) {
    fetch(`/admin/promo-banners/${id}/edit`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            document.getElementById('promoBannerModalTitle').textContent = 'Edit Banner Customer';
            document.getElementById('promoBannerSubmitText').textContent = 'Update Banner';
            document.getElementById('promoBannerForm').action = `/admin/promo-banners/${id}`;
            document.getElementById('promoBannerMethod').value = 'PUT';
            document.getElementById('promo_banner_image_label').innerHTML = 'Gambar Banner (Kosongkan jika tidak diubah)';
            document.getElementById('promo_banner_image').required = false;
            
            document.getElementById('promo_banner_title').value = data.title || '';
            document.getElementById('promo_banner_description').value = data.description || '';
            document.getElementById('promo_banner_cta_text').value = data.cta_text || '';
            document.getElementById('promo_banner_cta_link').value = data.cta_link || '';
            document.getElementById('promo_banner_sort').value = data.sort_order || 0;
            
            if (data.image_path) {
                document.getElementById('promo_banner_preview').style.display = 'block';
                document.getElementById('promo_banner_preview_img').src = `/storage/${data.image_path}`;
            } else {
                document.getElementById('promo_banner_preview').style.display = 'none';
            }
            
            document.getElementById('promoBannerModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memuat data banner. Silakan coba lagi.');
        });
}

// Image preview
document.getElementById('promo_banner_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('promo_banner_preview').style.display = 'block';
            document.getElementById('promo_banner_preview_img').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

// Close modal on overlay click
window.addEventListener('click', function(event) {
    if (event.target.id === 'promoBannerModal') {
        closePromoBannerModal();
    }
});
</script>
