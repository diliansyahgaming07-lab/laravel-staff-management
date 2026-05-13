@extends('index')
@section('content')
<div class="card card-custom" data-aos="fade-up">
    <div class="card-header-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="text-center py-2">
            <i class="fas fa-info-circle fa-2x"></i>
            <h2 class="fw-bold mt-2 mb-0">Tentang Kami</h2>
        </div>
    </div>
    <div class="card-body">
        <!-- Profile Developer -->
        <div class="text-center mb-5" data-aos="zoom-in">
            <div class="rounded-circle bg-gradient p-3 d-inline-block mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-user-graduate fa-4x text-white"></i>
            </div>
            <h2 class="fw-bold" style="color: #667eea;">Aqila Diliansyah Putra</h2>
            <h5 class="text-muted">
                <i class="fas fa-id-card me-2"></i> NIM: 0110225025
            </h5>
            <div class="badge bg-primary p-2 mb-3">
                <i class="fas fa-code me-1"></i> Fullstack Web Developer
            </div>
            <p class="lead">
                Mahasiswa Teknik Informatika di STT Nurul Fikri
            </p>
        </div>

        <!-- Tentang Aplikasi -->
        <div class="row mt-4" data-aos="fade-right">
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-globe fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold">Tentang Aplikasi</h5>
                        <p>Aplikasi ini dibuat untuk memenuhi tugas Praktikum Laravel dengan tema <strong>Layouting Web & Migrasi Database</strong>.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold">Teknologi yang Digunakan</h5>
                        <div class="row mt-2">
                            <div class="col-4">
                                <i class="fab fa-laravel fa-2x text-danger"></i>
                                <small>Laravel</small>
                            </div>
                            <div class="col-4">
                                <i class="fab fa-bootstrap fa-2x text-primary"></i>
                                <small>Bootstrap</small>
                            </div>
                            <div class="col-4">
                                <i class="fas fa-database fa-2x text-warning"></i>
                                <small>MySQL</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fitur Aplikasi -->
        <div class="row mt-4" data-aos="fade-left">
            <div class="col-12">
                <h4 class="fw-bold text-center mb-4">
                    <i class="fas fa-star text-warning"></i> Fitur Aplikasi
                </h4>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-users fa-2x text-primary"></i>
                    <p class="mt-2">Manajemen Staff</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-plus-circle fa-2x text-success"></i>
                    <p class="mt-2">Tambah Data</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-edit fa-2x text-warning"></i>
                    <p class="mt-2">Edit Data</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="text-center">
                    <i class="fas fa-trash-alt fa-2x text-danger"></i>
                    <p class="mt-2">Hapus Data</p>
                </div>
            </div>
        </div>

        <!-- Informasi Tugas -->
        <div class="alert alert-info mt-4" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <i class="fas fa-file-alt fa-3x"></i>
                </div>
                <div class="col-md-10">
                    <h5 class="fw-bold mb-1">Informasi Tugas</h5>
                    <p class="mb-0">
                        Tugas ini merupakan implementasi dari 2 modul: 
                        <strong>Layouting Web dengan Bootstrap</strong> dan 
                        <strong>Migrasi Database & CRUD dengan Laravel</strong>.
                        Sistem dapat melakukan operasi Create, Read, Update, Delete (CRUD) pada data staff.
                    </p>
                </div>
            </div>
        </div>

        <!-- Credit Footer -->
        <div class="text-center mt-4 pt-3 border-top">
            <small>
                <i class="fas fa-copyright me-1"></i> 2025 
                <strong>Aqila Diliansyah Putra (0110225025)</strong> | 
                STT Nurul Fikri
            </small>
        </div>
    </div>
</div>
@endsection