@extends('layouts.admin')

@section('page-title', 'Edit Karyawan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-user-pen page-title-icon"></i>
                <div>
                    <h1 class="page-title">Edit Data Karyawan</h1>
                    <p class="page-subtitle">{{ $employee->name }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.employees.update', $employee) }}" method="POST" class="form-layout">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Informasi Karyawan</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="employee_code" class="form-label">Kode Karyawan</label>
                        <input type="text" id="employee_code" value="{{ $employee->employee_code }}" class="form-input" readonly disabled>
                        <small class="form-hint">Kode karyawan tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Karyawan</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" class="form-input @error('name') is-invalid @enderror" placeholder="Contoh: Ahmad Hidayat" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label required">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}" class="form-input @error('email') is-invalid @enderror" placeholder="Contoh: ahmad@email.com" required>
                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label required">Nomor HP</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}" class="form-input @error('phone') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="position" class="form-label required">Jabatan</label>
                        <select name="position" id="position" class="form-select @error('position') is-invalid @enderror" required>
                            <option value="">Pilih Jabatan</option>
                            <option value="Kasir" {{ old('position', $employee->position) == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="Admin" {{ old('position', $employee->position) == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Kurir" {{ old('position', $employee->position) == 'Kurir' ? 'selected' : '' }}>Kurir</option>
                            <option value="Owner" {{ old('position', $employee->position) == 'Owner' ? 'selected' : '' }}>Owner</option>
                            <option value="Staff" {{ old('position', $employee->position) == 'Staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        @error('position')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label required">Status</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="salary" class="form-label">Gaji</label>
                        <input type="number" name="salary" id="salary" value="{{ old('salary', $employee->salary) }}" class="form-input @error('salary') is-invalid @enderror" placeholder="Contoh: 3000000" min="0" step="10000">
                        @error('salary')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="hire_date" class="form-label">Tanggal Bergabung</label>
                        <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" class="form-input @error('hire_date') is-invalid @enderror">
                        @error('hire_date')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea name="address" id="address" rows="3" class="form-textarea @error('address') is-invalid @enderror" placeholder="Alamat lengkap karyawan...">{{ old('address', $employee->address) }}</textarea>
                    @error('address')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Update Data</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
