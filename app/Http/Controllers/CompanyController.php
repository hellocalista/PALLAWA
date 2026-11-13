<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Models\{
    JobVacancy,
    JobApplication,
    User,
    WorkHistory
};

class CompanyController extends Controller
{
    public function profile()
    {
        $u = auth()->user();
        $profile = $u->companyProfile()->firstOrCreate();

        return view('company.profile', compact('u', 'profile'));
    }

    public function updateProfile(Request $r)
    {
        $u = auth()->user();

        $d = $r->validate([
            'name' => 'required|max:120',
            'email' => 'required|email|unique:users,email,' . $u->id,
            'industry' => 'nullable',
            'phone' => 'nullable',
            'address' => 'nullable',
            'city' => 'nullable',
            'website' => 'nullable|url',
            'description' => 'nullable',
            'logo' => 'nullable|image|max:3072'
        ]);

        $u->update(collect($d)->only(['name', 'email'])->all());

        $p = $u->companyProfile()->firstOrCreate();

        $p->fill(
            collect($d)->except(['name', 'email', 'logo'])->all()
        );

        if ($r->hasFile('logo')) {
            $p->logo = $r->file('logo')->store('companies', 'public');
        }

        $p->save();

        return back()->with('success', 'Profil perusahaan diperbarui.');
    }

    public function requestVerification()
    {
        $p = auth()->user()->companyProfile()->firstOrCreate();

        $p->update([
            'verification_status' => 'pending',
            'verification_requested_at' => now()
        ]);

        return back()->with('success', 'Pengajuan verifikasi dikirim ke Admin.');
    }

    public function index()
    {
        $vacancies = JobVacancy::withCount([
            'applications as accepted_count' => fn($q) =>
                $q->where('status', 'accepted')
        ])
            ->where('company_id', auth()->id())
            ->latest()
            ->get();

        return view('company.vacancies', compact('vacancies'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'title' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'job_type' => 'required|string|max:80',
            'required_workers' => 'required|integer|min:1|max:100000',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|gte:salary_min',
            'description' => 'required|string',
            'requirements' => 'nullable|string'
        ]);

        JobVacancy::create($d + [
            'company_id' => auth()->id(),
            'is_active' => true
        ]);

        return back()->with('success', 'Lowongan berhasil dibuat.');
    }

    public function update(Request $r, $id)
    {
        $v = JobVacancy::where('company_id', auth()->id())
            ->findOrFail($id);

        $v->update(
            $r->validate([
                'is_active' => 'required|boolean'
            ])
        );

        return back()->with('success', 'Status lowongan diperbarui.');
    }

    public function destroy($id)
    {
        JobVacancy::where('company_id', auth()->id())
            ->findOrFail($id)
            ->delete();

        return back()->with('success', 'Lowongan dihapus.');
    }

    // DAFTAR LAMARAN
    public function applications()
    {
        $apps = JobApplication::with([
            'vacancy',
            'worker.workerProfile',
            'cvDocument'
        ])
            ->whereHas('vacancy', fn($q) =>
                $q->where('company_id', auth()->id())
            )
            ->latest()
            ->paginate(15);

        return view('company.applications', compact('apps'));
    }

    // DOWNLOAD CV PELAMAR
    public function downloadApplicantCv(JobApplication $application)
    {
        // Pastikan perusahaan hanya mengakses lamaran pada lowongannya sendiri.
        $application->loadMissing(['vacancy', 'cvDocument']);

        abort_unless(
            (int) $application->vacancy->company_id === (int) auth()->id(),
            403
        );

        $cv = $application->cvDocument;

        // Pastikan CV tersedia dan benar-benar milik pelamar.
        abort_unless(
            $cv &&
            (int) $cv->worker_id === (int) $application->worker_id &&
            strtoupper(trim($cv->type)) === 'CV',
            404
        );

        // File CV disimpan pada disk privat.
        abort_unless(
            Storage::disk('local')->exists($cv->file_path),
            404
        );

        $filename = Str::slug($cv->title);

        if ($filename === '') {
            $filename = 'cv-pelamar';
        }

        return Storage::disk('local')->download(
            $cv->file_path,
            $filename . '.pdf'
        );
    }

    // UPDATE STATUS LAMARAN
    public function updateApplication(Request $r, JobApplication $application)
    {
        $d = $r->validate([
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        abort_unless(
            (int) $application->vacancy->company_id === (int) auth()->id(),
            403
        );

        DB::transaction(function () use ($application, $d) {

            $vacancy = JobVacancy::whereKey($application->vacancy_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedApplication = JobApplication::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            $acceptedNow = $vacancy->applications()
                ->where('status', 'accepted')
                ->count();

            if (
                $d['status'] === 'accepted' &&
                $lockedApplication->status !== 'accepted' &&
                $acceptedNow >= (int) $vacancy->required_workers
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'status' => 'Kuota lowongan sudah terpenuhi. Pelamar baru tidak dapat diterima.'
                ]);
            }

            $lockedApplication->update($d);

            $acceptedAfter = $vacancy->applications()
                ->where('status', 'accepted')
                ->count();

            $vacancy->update([
                'is_active' => $acceptedAfter < (int) $vacancy->required_workers
            ]);
        });

        return back()->with(
            'success',
            'Status lamaran diperbarui. Kuota lowongan diperiksa otomatis.'
        );
    }

    // DIREKTORI PEKERJA
    public function workers()
    {
        $companyId = auth()->id();

        $workers = User::where('role', 'worker')
            ->whereExists(function ($query) use ($companyId) {
                $query->select(DB::raw(1))
                    ->from('job_applications')
                    ->join(
                        'job_vacancies',
                        'job_applications.vacancy_id',
                        '=',
                        'job_vacancies.id'
                    )
                    ->whereColumn(
                        'job_applications.worker_id',
                        'users.id'
                    )
                    ->where('job_applications.status', 'accepted')
                    ->where('job_vacancies.company_id', $companyId);
            })
            ->with('workerProfile')
            ->latest()
            ->paginate(15);

        return view('company.workers', compact('workers'));
    }

    public function storeWorker(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:100',
            'job_type' => 'nullable|string|max:80',
            'education' => 'nullable|string|max:120',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $worker = User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'phone' => $d['phone'] ?? null,
            'password' => $d['password'],
            'role' => 'worker',
            'is_active' => true
        ]);

        $worker->workerProfile()->create([
            'city' => $d['city'] ?? null,
            'job_type' => $d['job_type'] ?? null,
            'education' => $d['education'] ?? null
        ]);

        return back()->with(
            'success',
            'Akun pekerja berhasil ditambahkan ke direktori. Sampaikan email dan password awal secara aman kepada pekerja.'
        );
    }

    public function verifyHistory(Request $r, $id)
    {
        $h = WorkHistory::findOrFail($id);

        $h->update([
            'verification_status' => $r->validate([
                'status' => 'required|in:verified,rejected'
            ])['status'],
            'verified_by' => auth()->id()
        ]);

        return back()->with(
            'success',
            'Verifikasi pengalaman diperbarui.'
        );
    }
}
