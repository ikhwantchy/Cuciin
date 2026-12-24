<form action="{{ route("admin.homepage.$name.toggle", $model) }}" method="POST">
    @csrf
    <button class="btn btn-sm btn-outline-secondary">{{ $model->is_active ? 'Sembunyikan' : 'Tampilkan' }}</button>
</form>
<form action="{{ route("admin.homepage.$name.destroy", $model) }}" method="POST" onsubmit="return confirm('Hapus ini dari beranda?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger">Hapus</button>
</form>
