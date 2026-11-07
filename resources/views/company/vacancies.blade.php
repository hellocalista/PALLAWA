@extends('layouts.app')
@section('title','Kelola Lowongan')
@section('content')
<div class="page-heading"><div><div class="eyebrow">REKRUTMEN</div><h3 class="page-title">Kelola Lowongan</h3><p class="page-subtitle">Buat lowongan, tentukan kebutuhan tenaga kerja, dan pantau pemenuhan kuota.</p></div></div>
<form class="panel mb-4" method="POST" action="{{ route('company.vacancies.store') }}">
    @csrf
    <h5 class="panel-title mb-1">Buat Lowongan Baru</h5><p class="panel-subtitle mb-3">Tentukan jumlah pekerja yang dibutuhkan. Lowongan otomatis ditutup ketika kuota diterima terpenuhi.</p>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Judul posisi</label><input class="form-control" name="title" placeholder="Contoh: IT Engineer" required></div>
        <div class="col-md-3"><label class="form-label">Lokasi</label><input class="form-control" name="location" placeholder="Kota / lokasi kerja" required></div>
        <div class="col-md-3"><label class="form-label">Jenis pekerjaan</label><input class="form-control" name="job_type" placeholder="Full-time / Magang" required></div>
        <div class="col-md-3"><label class="form-label">Jumlah pekerja dibutuhkan</label><input class="form-control" type="number" name="required_workers" min="1" value="1" required></div>
        <div class="col-md-3"><label class="form-label">Gaji minimum</label><input class="form-control" type="number" name="salary_min" min="0" placeholder="Opsional"></div>
        <div class="col-md-3"><label class="form-label">Gaji maksimum</label><input class="form-control" type="number" name="salary_max" min="0" placeholder="Opsional"></div>
        <div class="col-12"><label class="form-label">Deskripsi pekerjaan</label><textarea class="form-control" name="description" rows="4" placeholder="Jelaskan tanggung jawab pekerjaan..." required></textarea></div>
        <div class="col-12"><label class="form-label">Persyaratan / kualifikasi</label><textarea class="form-control" name="requirements" rows="3" placeholder="Tuliskan persyaratan kandidat..."></textarea></div>
    </div>
    <button class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-2"></i>Publikasikan Lowongan</button>
</form>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="panel-title">Daftar Lowongan</h5><span class="text-muted small">{{ $vacancies->count() }} lowongan</span></div>
    @forelse($vacancies as $v)
        <div class="vacancy-item border-bottom py-3">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1"><strong>{{ $v->title }}</strong><span class="badge {{ $v->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $v->is_active ? 'Aktif' : 'Penuh / Nonaktif' }}</span></div>
                    <div class="small text-muted">{{ $v->location }} · {{ $v->job_type }}</div>
                    <div class="small mt-2"><strong>{{ $v->accepted_count ?? $v->applications()->where('status','accepted')->count() }}</strong> dari <strong>{{ $v->required_workers }}</strong> pekerja diterima</div>
                    <div class="progress mt-2" style="max-width:320px;height:7px"><div class="progress-bar" style="width:{{ min(100, (($v->accepted_count ?? $v->applications()->where('status','accepted')->count()) / max(1,$v->required_workers))*100) }}%"></div></div>
                </div>
                <form method="POST" action="{{ route('company.vacancies.destroy',$v) }}" onsubmit="return confirm('Hapus lowongan ini beserta data lamarannya?')">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-regular fa-trash-can me-1"></i>Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state"><i class="fa-regular fa-rectangle-list"></i><strong>Belum ada lowongan</strong>Lowongan yang dibuat akan tampil di sini.</div>
    @endforelse
</div>
@endsection
