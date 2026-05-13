@extends('index')
@section('content')
<div class="card card-custom" data-aos="fade-up">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-users me-2"></i>
            <span style="font-size: 1.2rem;">Data Staff Management</span>
        </div>
        <a href="/staff/create" class="btn btn-light btn-gradient">
            <i class="fas fa-plus-circle me-1"></i> Tambah Staff
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-in">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form Pencarian -->
        <form action="/staff" method="GET" class="mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="fas fa-search text-primary"></i>
                </span>
                <input type="text" name="search" class="form-control" placeholder="Cari staff berdasarkan nama, NIP, atau email..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                @if(isset($search))
                    <a href="/staff" class="btn btn-secondary">
                        <i class="fas fa-sync-alt me-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Statistik -->
        <div class="row mb-4" data-aos="fade-up" data-aos-delay="150">
            <div class="col-md-3 col-6">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h5 class="mb-0">{{ $ar_staff->total() }}</h5>
                        <small>Total Staff</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-mars fa-2x mb-2"></i>
                        <h5 class="mb-0">{{ $ar_staff->where('gender', 'L')->count() }}</h5>
                        <small>Laki-laki</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-venus fa-2x mb-2"></i>
                        <h5 class="mb-0">{{ $ar_staff->where('gender', 'P')->count() }}</h5>
                        <small>Perempuan</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope fa-2x mb-2"></i>
                        <h5 class="mb-0">{{ $ar_staff->count() }}</h5>
                        <small>Email Terdaftar</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data Staff -->
        <div class="table-responsive" data-aos="fade-up" data-aos-delay="200">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-id-card me-1"></i> NIP</th>
                        <th><i class="fas fa-user me-1"></i> Nama</th>
                        <th><i class="fas fa-venus-mars me-1"></i> Gender</th>
                        <th><i class="fas fa-map-marker-alt me-1"></i> Alamat</th>
                        <th><i class="fas fa-envelope me-1"></i> Email</th>
                        <th><i class="fas fa-cog me-1"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ar_staff as $staff)
                    <tr data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <td><span class="badge bg-primary">{{ $staff->nip }}</span></td>
                        <td><strong>{{ $staff->name }}</strong></td>
                        <td>
                            @if($staff->gender == 'L')
                                <span class="badge bg-info"><i class="fas fa-mars"></i> Laki-laki</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-venus"></i> Perempuan</span>
                            @endif
                        </td>
                        <td><i class="fas fa-location-dot text-secondary me-1"></i> {{ $staff->alamat }}</td>
                        <td><i class="fas fa-envelope text-secondary me-1"></i> {{ $staff->email }}</td>
                        <td>
                            <a href="/staff/{{ $staff->id }}/edit" class="btn btn-sm btn-warning me-1" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="/staff/{{ $staff->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus staff {{ $staff->name }}?')" title="Hapus">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-database fa-3x text-secondary mb-3 d-block"></i>
                            <h5>Tidak ada data staff</h5>
                            <p>Silakan tambah staff baru dengan klik tombol "Tambah Staff"</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4" data-aos="fade-up" data-aos-delay="250">
            <div class="text-muted">
                <i class="fas fa-info-circle"></i> Menampilkan {{ $ar_staff->firstItem() ?? 0 }} - {{ $ar_staff->lastItem() ?? 0 }} dari {{ $ar_staff->total() }} data
            </div>
            <div>
                {{ $ar_staff->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<script>
    // Auto hide alert after 3 seconds
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }
    }, 3000);
</script>
@endsection