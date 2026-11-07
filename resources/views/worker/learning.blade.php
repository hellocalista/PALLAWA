@extends('layouts.app')
@section('title','Pelatihan & Perlindungan')
@section('content')
<div class="page-heading"><div><div class="eyebrow">PENGEMBANGAN KOMPETENSI</div><h3 class="page-title">Pelatihan & Perlindungan Pekerja</h3><p class="page-subtitle">Temukan program dari penyelenggara resmi dan pelajari informasi perlindungan pekerja.</p></div></div>
<div class="row g-3">
 <div class="col-lg-7"><div class="panel h-100"><div class="d-flex align-items-center justify-content-between mb-3"><div><h5 class="panel-title">Program Pelatihan</h5><p class="panel-subtitle">Tautan menuju portal resmi penyelenggara.</p></div><i class="fa-solid fa-graduation-cap text-primary fs-4"></i></div>
 @forelse($trainings as $t)
 <div class="training-item border rounded-3 p-3 mb-3"><div class="d-flex justify-content-between align-items-start gap-3"><div class="min-w-0"><span class="badge bg-light text-primary mb-2">{{ $t->provider ?: 'Penyelenggara' }}</span><h6 class="fw-bold mb-1">{{ $t->title }}</h6><div class="small text-muted mb-2"><i class="fa-solid fa-location-dot me-1"></i>{{ $t->location ?: 'Lihat ketentuan di portal' }}</div><p class="small text-secondary mb-0">{{ $t->description }}</p></div><i class="fa-solid fa-arrow-up-right-from-square text-secondary"></i></div>
 @if($t->registration_url)<a class="btn btn-sm btn-outline-primary mt-3" href="{{ $t->registration_url }}" target="_blank" rel="noopener noreferrer">Kunjungi portal pelatihan <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i></a>@endif</div>
 @empty<p class="text-muted mb-0">Belum ada program pelatihan yang ditambahkan admin.</p>@endforelse
 <div class="small text-muted">Catatan: PALLAWA mengarahkan ke katalog resmi. Ketersediaan kelas, biaya, jadwal, dan persyaratan dapat berubah sesuai penyelenggara.</div></div></div>
 <div class="col-lg-5"><div class="panel h-100"><div class="d-flex align-items-center justify-content-between mb-3"><div><h5 class="panel-title">Perlindungan Pekerja</h5><p class="panel-subtitle">Informasi dan edukasi hak pekerja.</p></div><i class="fa-solid fa-shield-heart text-primary fs-4"></i></div>
 @forelse($protections as $p)<div class="border-bottom py-3"><span class="badge bg-light text-primary mb-2">{{ $p->category ?: 'Informasi' }}</span><h6 class="fw-bold mb-1">{{ $p->title }}</h6><p class="small text-secondary mb-0">{{ $p->content }}</p></div>@empty<p class="text-muted mb-0">Belum ada artikel perlindungan.</p>@endforelse</div></div>
</div>
@endsection
