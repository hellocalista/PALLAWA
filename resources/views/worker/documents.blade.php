@extends('layouts.app')

@section('title', 'Dokumen')

@section('content')

<h3 class="page-title">Dokumen Pendukung</h3>

<form class="panel mb-3"
      method="POST"
      enctype="multipart/form-data"
      action="{{ route('worker.documents.store') }}">

    @csrf

    <label class="form-label">Nama Dokumen</label>
    <input
        class="form-control mb-2"
        type="text"
        name="title"
        value="{{ old('title') }}"
        placeholder="Contoh: CV Pallawa"
        required
    >

    <label class="form-label">Jenis Dokumen</label>
    <select class="form-select mb-2" name="type" id="documentType" required>
        <option value="">Pilih Jenis Dokumen</option>
        <option value="CV" @selected(old('type') === 'CV')>CV</option>
        <option value="Sertifikat" @selected(old('type') === 'Sertifikat')>Sertifikat</option>
        <option value="KTP" @selected(old('type') === 'KTP')>KTP</option>
        <option value="Ijazah" @selected(old('type') === 'Ijazah')>Ijazah</option>
        <option value="Lainnya" @selected(old('type') === 'Lainnya')>Lainnya</option>
    </select>

    <label class="form-label">File Dokumen</label>
    <input
        class="form-control mb-2"
        type="file"
        name="file"
        id="documentFile"
        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
        required
    >

    <small class="text-muted d-block mb-3" id="fileInfo">
        Format yang didukung: PDF, JPG, PNG, DOC, DOCX. Maksimal 10 MB.
    </small>

    <button class="btn btn-primary" type="submit">
        Upload Dokumen
    </button>

</form>

<div class="panel">

    <h5 class="mb-3">Dokumen Saya</h5>

    @forelse($docs as $d)

        <p>
            @if(strtoupper($d->type) === 'CV')
                <a href="{{ route('worker.documents.download', $d->id) }}">
                    {{ $d->title }}
                </a>
            @else
                <a href="{{ Storage::url($d->file_path) }}" target="_blank">
                    {{ $d->title }}
                </a>
            @endif

            · {{ $d->type }}
        </p>

    @empty

        <p class="text-muted">Belum ada dokumen.</p>

    @endforelse

</div>

<script>
    const documentType = document.getElementById('documentType');
    const documentFile = document.getElementById('documentFile');
    const fileInfo = document.getElementById('fileInfo');

    documentType.addEventListener('change', function () {
        if (this.value === 'CV') {
            documentFile.setAttribute('accept', '.pdf');
            fileInfo.textContent = 'CV hanya menerima format PDF. Maksimal 10 MB.';
        } else {
            documentFile.setAttribute('accept', '.pdf,.jpg,.jpeg,.png,.doc,.docx');
            fileInfo.textContent = 'Format yang didukung: PDF, JPG, PNG, DOC, DOCX. Maksimal 10 MB.';
        }
    });
</script>

@endsection
