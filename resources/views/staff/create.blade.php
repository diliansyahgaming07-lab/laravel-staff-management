@extends('index')
@section('content')
<div class="card card-custom" data-aos="fade-up">
    <div class="card-header-custom">
        <i class="fas fa-plus-circle me-2"></i>
        <span style="font-size: 1.2rem;">Tambah Data Staff Baru</span>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" data-aos="fade-in">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Error!</strong> Silakan periksa form berikut:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="/staff/store" method="POST" data-aos="fade-up" data-aos-delay="100">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-id-card text-primary"></i> NIP <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" 
                           placeholder="3 digit angka" required maxlength="3" value="{{ old('nip') }}">
                    <small class="text-muted">Contoh: 001, 002, dst</small>
                    @error('nip') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-user text-primary"></i> Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Nama staff" required value="{{ old('name') }}">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-venus-mars text-primary"></i> Gender <span class="text-danger">*</span>
                    </label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Pilih Gender</option>
                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>👨 Laki-laki</option>
                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>👩 Perempuan</option>
                    </select>
                    @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-envelope text-primary"></i> Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="staff@email.com" required value="{{ old('email') }}">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-map-marker-alt text-primary"></i> Alamat <span class="text-danger">*</span>
                </label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                          rows="3" placeholder="Alamat lengkap staff" required>{{ old('alamat') }}</textarea>
                @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="d-flex justify-content-between">
                <a href="/staff" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-1"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection