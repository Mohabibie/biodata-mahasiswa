@extends('layouts.app')
@section('content')
<div class="card p-4 mb-4 text-white" style="background: linear-gradient(90deg, #4f46e5, #7c3aed);">
    <h3 class="mb-1">Dashboard</h3>
    <p class="mb-0">Selamat datang, Tonni Hidayat. Silakan pilih menu di bawah.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('mahasiswa.index') }}" class="text-decoration-none">
            <div class="card menu-card text-center p-4">
                <i class="bi bi-people-fill menu-icon text-primary"></i>
                <h5 class="mt-2 text-dark">Data Mahasiswa</h5>
                <p class="text-muted mb-0">Total: {{ $total }} data</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('mahasiswa.create') }}" class="text-decoration-none">
            <div class="card menu-card text-center p-4">
                <i class="bi bi-person-plus-fill menu-icon text-success"></i>
                <h5 class="mt-2 text-dark">Tambah Mahasiswa</h5>
                <p class="text-muted mb-0">Input biodata baru</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('mahasiswa.index') }}" class="text-decoration-none">
            <div class="card menu-card text-center p-4">
                <i class="bi bi-pencil-square menu-icon text-warning"></i>
                <h5 class="mt-2 text-dark">Edit / Hapus</h5>
                <p class="text-muted mb-0">Kelola data yang ada</p>
            </div>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    Swal.fire({
        icon: 'success',
        title: 'Selamat Datang!',
        text: 'Selamat datang, Tonni Hidayat',
        confirmButtonText: 'Masuk ke Dashboard',
        confirmButtonColor: '#4f46e5',
        allowOutsideClick: false
    });
</script>
@endpush