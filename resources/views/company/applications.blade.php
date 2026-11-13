@extends('layouts.app')

@section('title', 'Daftar Pelamar')

@section('content')

<div class="page-heading">
    <div>
        <div class="eyebrow">REKRUTMEN</div>
        <h3 class="page-title">Daftar Pelamar</h3>
        <p class="page-subtitle">
            Tinjau pelamar dan perbarui status seleksi sesuai kebutuhan lowongan.
        </p>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Pekerja</th>
                    <th>Lowongan</th>
                    <th>CV</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($apps as $a)

                    <tr>
                        <td>
                            <div class="fw-semibold">
                                {{ $a->worker->name }}
                            </div>
                            <small class="text-muted">
                                {{ $a->worker->email }}
                            </small>
                        </td>

                        <td>
                            {{ $a->vacancy->title }}

                            <div class="small text-muted mt-1">
                                Kuota:
                                {{ $a->vacancy->applications()->where('status', 'accepted')->count() }}/{{ $a->vacancy->required_workers }}
                                diterima
                            </div>
                        </td>

                        <td>
                            @if($a->cvDocument)
                                <a
                                    href="{{ route('company.applications.cv', $a) }}"
                                    class="btn btn-outline-primary btn-sm"
                                >
                                    <i class="bi bi-download"></i>
                                    Unduh CV
                                </a>
                            @else
                                <span class="text-muted small">
                                    Belum dilampirkan
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="badge {{ $a->status === 'accepted' ? 'text-bg-success' : ($a->status === 'rejected' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>

                        <td>
                            <form
                                class="application-status-form"
                                method="POST"
                                action="{{ route('company.applications.update', $a) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <select
                                    name="status"
                                    class="form-select application-status-select"
                                    aria-label="Status lamaran"
                                >
                                    <option value="pending" @selected($a->status === 'pending')>
                                        Pending
                                    </option>

                                    <option value="accepted" @selected($a->status === 'accepted')>
                                        Accepted
                                    </option>

                                    <option value="rejected" @selected($a->status === 'rejected')>
                                        Rejected
                                    </option>
                                </select>

                                <button class="btn btn-primary btn-sm" type="submit">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada pelamar.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    {{ $apps->links() }}

</div>

@endsection
