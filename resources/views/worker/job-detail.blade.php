@extends('layouts.app')

@section('title', $vacancy->title)

@section('content')

<div class="panel">

    <h3>{{ $vacancy->title }}</h3>

    <p class="text-muted">
        {{ $vacancy->location }} · {{ $vacancy->job_type }}
    </p>

    <h5>Deskripsi</h5>
    <p>{!! nl2br(e($vacancy->description)) !!}</p>

    <h5>Kualifikasi</h5>
    <p>{!! nl2br(e($vacancy->requirements)) !!}</p>

    <hr>

    <h5 class="mb-3">Formulir Lamaran</h5>

    @if($cvDocuments->isEmpty())

        <div class="alert alert-warning">
            <strong>CV belum tersedia.</strong>
            <p class="mb-2">
                Kamu harus mengunggah CV dalam format PDF sebelum melamar pekerjaan.
            </p>

            <a href="{{ route('worker.documents.index') }}" class="btn btn-primary btn-sm">
                Upload CV Sekarang
            </a>
        </div>

    @else

        <form method="POST" action="{{ route('worker.jobs.apply', $vacancy) }}">

            @csrf

            <label class="form-label">Pilih CV</label>

            <select
                class="form-select mb-2"
                name="cv_document_id"
                required
            >
                <option value="">Pilih CV yang akan dilampirkan</option>

                @foreach($cvDocuments as $cv)
                    <option
                        value="{{ $cv->id }}"
                        @selected(old('cv_document_id') == $cv->id)
                    >
                        {{ $cv->title }}
                    </option>
                @endforeach

            </select>

            @error('cv_document_id')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <label class="form-label">Surat Pengantar (Opsional)</label>

            <textarea
                class="form-control mb-3"
                name="cover_letter"
                rows="4"
                placeholder="Tuliskan surat pengantar untuk perusahaan..."
            >{{ old('cover_letter') }}</textarea>

            @error('cover_letter')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <button class="btn btn-primary" type="submit">
                Lamar Pekerjaan
            </button>

        </form>

    @endif

</div>

@endsection
