
@extends('layouts.app')

@section('title', 'Profil Pekerja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Profil Pekerja</h3>
        <p class="text-muted mb-0">Kelola informasi dan identitas profil Anda.</p>
    </div>
</div>

<form
    class="panel"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('worker.profile.update') }}"
>
    @csrf
    @method('PUT')

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input
                type="text"
                class="form-control"
                name="name"
                value="{{ old('name', $u->name) }}"
                required
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                name="email"
                value="{{ old('email', $u->email) }}"
                required
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Nomor HP</label>
            <input
                type="text"
                class="form-control"
                name="phone"
                value="{{ old('phone', $u->phone) }}"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Kota</label>
            <input
                type="text"
                class="form-control"
                name="city"
                value="{{ old('city', $profile->city) }}"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Jenis Pekerjaan</label>
            <input
                type="text"
                class="form-control"
                name="job_type"
                value="{{ old('job_type', $profile->job_type) }}"
                placeholder="Contoh: Karyawan, Freelancer"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Pendidikan</label>
            <input
                type="text"
                class="form-control"
                name="education"
                value="{{ old('education', $profile->education) }}"
                placeholder="Pendidikan terakhir"
            >
        </div>

        <div class="col-12">
            <label class="form-label">Bio</label>
            <textarea
                class="form-control"
                name="bio"
                rows="4"
                placeholder="Ceritakan sedikit tentang diri Anda..."
            >{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Foto Profil</label>

            <div class="d-flex align-items-center gap-3 flex-wrap">

                <div
                    style="
                        width:70px;
                        height:70px;
                        min-width:70px;
                        max-width:70px;
                        min-height:70px;
                        max-height:70px;
                        border-radius:50%;
                        overflow:hidden;
                        background:#e9eef5;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        flex-shrink:0;
                    "
                >
                    @if($profile->photo)
                        <img
                            src="{{ Storage::url($profile->photo) }}"
                            alt="Foto profil {{ $u->name }}"
                            style="
                                width:70px;
                                height:70px;
                                min-width:70px;
                                max-width:70px;
                                object-fit:cover;
                                object-position:center;
                                display:block;
                            "
                        >
                    @else
                        <span style="font-size:24px;font-weight:700;">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </span>
                    @endif
                </div>

                <div class="flex-grow-1" style="min-width:0;">
                    <input
                        type="file"
                        class="form-control"
                        name="photo"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted d-block mt-2">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                        Foto akan ditampilkan dengan ukuran tetap 70 × 70 px.
                    </small>
                </div>

            </div>
        </div>

    </div>

    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk me-2"></i>
            Simpan Profil
        </button>
    </div>

</form>
@endsection
