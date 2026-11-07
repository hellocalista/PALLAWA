@extends('layouts.app')
@section('title','Direktori Pekerja')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">TALENTA TERDAFTAR</div>
        <h3 class="page-title">Direktori Pekerja</h3>
        <p class="page-subtitle">Lihat pekerja yang terdaftar atau tambahkan akun pekerja baru.</p>
    </div>
    <a href="#form-tambah-pekerja" class="btn btn-primary"><i class="fa-solid fa-user-plus me-2"></i>Tambah Pekerja</a>
</div>

<div class="panel mb-4" id="form-tambah-pekerja">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div><h5 class="panel-title">Tambah Pekerja</h5><p class="panel-subtitle">Buat akun Worker agar pekerja masuk ke direktori PALLAWA.</p></div>
        <span class="badge text-bg-light">Akun baru</span>
    </div>
    <form method="POST" action="{{ route('company.workers.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama lengkap</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="col-md-4"><label class="form-label">Nomor HP</label><input class="form-control" name="phone" value="{{ old('phone') }}"></div>
            <div class="col-md-4"><label class="form-label">Kota</label><input class="form-control" name="city" value="{{ old('city') }}"></div>
            <div class="col-md-4"><label class="form-label">Bidang pekerjaan</label><input class="form-control" name="job_type" value="{{ old('job_type') }}" placeholder="Contoh: IT Support"></div>
            <div class="col-md-6"><label class="form-label">Pendidikan</label><input class="form-control" name="education" value="{{ old('education') }}" placeholder="Pendidikan terakhir"></div>
            <div class="col-md-3"><label class="form-label">Password awal</label><input class="form-control" type="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="col-md-3"><label class="form-label">Konfirmasi password</label><input class="form-control" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
        </div>
        <div class="d-flex justify-content-end mt-3"><button class="btn btn-primary"><i class="fa-solid fa-user-plus me-2"></i>Simpan Pekerja</button></div>
    </form>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="panel-title">Pekerja Terdaftar</h5><span class="text-muted small">{{ $workers->total() }} pekerja</span></div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Kota</th><th>Bidang</th><th>Status Akun</th></tr></thead>
            <tbody>
            @forelse($workers as $w)
                <tr>
                    <td class="fw-semibold">{{ $w->name }}</td>
                    <td>{{ $w->email }}</td>
                    <td>{{ $w->workerProfile?->city ?: '—' }}</td>
                    <td>{{ $w->workerProfile?->job_type ?: '—' }}</td>
                    <td><span class="badge {{ $w->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $w->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pekerja terdaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $workers->links() }}
</div>
@endsection
