@extends('index')
@section('content')
<!-- Hero Section -->
<div class="card card-custom mb-4" data-aos="fade-down">
    <div class="card-header-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="text-center py-3">
            <i class="fas fa-graduation-cap fa-3x mb-2"></i>
            <h1 class="display-5 fw-bold">Selamat Datang di Staff Management System</h1>
            <p class="lead">Sistem Informasi Manajemen Data Staff Terintegrasi</p>
        </div>
    </div>
</div>

<!-- Profile Card -->
<div class="card card-custom mb-4" data-aos="fade-up" data-aos-delay="100">
    <div class="card-body text-center">
        <div class="profile-icon mb-3">
            <i class="fas fa-user-circle fa-5x" style="color: #667eea;"></i>
        </div>
        <h2 class="fw-bold" style="color: #667eea;">Aqila Diliansyah Putra</h2>
        <h5 class="text-muted mb-3">
            <i class="fas fa-id-card me-2"></i> NIM: 0110225025
        </h5>
        <div class="badge bg-gradient p-2 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-code me-1"></i> Fullstack Web Developer
        </div>
        <div class="row mt-4">
            <div class="col-md-4 col-6 mb-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fas fa-database fa-2x text-primary mb-2"></i>
                        <h6>Database</h6>
                        <small>MySQL + Laravel</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6 mb-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fab fa-bootstrap fa-2x text-primary mb-2"></i>
                        <h6>Frontend</h6>
                        <small>Bootstrap 5</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6 mb-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="fab fa-laravel fa-2x text-primary mb-2"></i>
                        <h6>Framework</h6>
                        <small>Laravel</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Section -->
<div class="row">
    <div class="col-md-6 mb-4" data-aos="fade-right" data-aos-delay="150">
        <div class="card card-custom h-100">
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-rocket fa-3x" style="color: #667eea;"></i>
                </div>
                <h4 class="text-center fw-bold">Apa yang Bisa Dilakukan?</h4>
                <hr>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mengelola Data Staff</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menambah Staff Baru</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mengedit Data Staff</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Menghapus Data Staff</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mencari Data Staff</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4" data-aos="fade-left" data-aos-delay="150">
        <div class="card card-custom h-100">
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-chart-line fa-3x" style="color: #764ba2;"></i>
                </div>
                <h4 class="text-center fw-bold">Statistik Sistem</h4>
                <hr>
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-2">
                            <i class="fas fa-users fa-2x text-primary"></i>
                            <h3 class="mt-2" id="totalStaff">0</h3>
                            <small>Total Staff</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-2">
                            <i class="fas fa-table fa-2x text-primary"></i>
                            <h3 class="mt-2">CRUD</h3>
                            <small>Fitur Lengkap</small>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="border rounded p-2">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                            <h3 class="mt-2">Active</h3>
                            <small>Sistem Berjalan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Development -->
<div class="card card-custom mt-3" data-aos="fade-up" data-aos-delay="200">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold">
                    <i class="fas fa-copyright me-2"></i> Developed By:
                </h5>
                <h3 style="color: #667eea;">Aqila Diliansyah Putra</h3>
                <p class="mb-0">
                    <i class="fas fa-id-card me-1"></i> NIM: 0110225025 |
                    <i class="fas fa-calendar-alt me-1 ms-2"></i> Tahun Akademik: 2025/2026 |
                    <i class="fas fa-university me-1 ms-2"></i> STT Nurul Fikri
                </p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-laptop-code fa-4x" style="color: #667eea;"></i>
            </div>
        </div>
    </div>
</div>

<script>
    // Fetch total staff count
    fetch('/staff/total')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalStaff').textContent = data.total;
        })
        .catch(error => console.log('Error:', error));
</script>
@endsection