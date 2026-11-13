<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Models\{
    WorkHistory,
    Skill,
    WorkerDocument,
    SavingsTransaction,
    JobVacancy,
    JobApplication,
    Training,
    Protection,
    ContractReminder
};

class WorkerController extends Controller
{
    public function profile()
    {
        $u = auth()->user();
        $profile = $u->workerProfile()->firstOrCreate();

        return view('worker.profile', compact('u', 'profile'));
    }

    public function updateProfile(Request $r)
    {
        $u = auth()->user();

        $d = $r->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,' . $u->id,
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:100',
            'job_type' => 'nullable|string|max:80',
            'education' => 'nullable|string|max:120',
            'bio' => 'nullable|string|max:3000',
            'photo' => 'nullable|image|max:2048'
        ]);

        $u->update(collect($d)->only(['name', 'email', 'phone'])->all());

        $p = $u->workerProfile()->firstOrCreate();

        $p->fill(
            collect($d)->except(['name', 'email', 'phone', 'photo'])->all()
        );

        if ($r->hasFile('photo')) {
            $p->photo = $r->file('photo')->store('workers', 'public');
        }

        $p->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function records()
    {
        $u = auth()->id();

        $histories = WorkHistory::where('worker_id', $u)->latest()->get();
        $skills = Skill::where('worker_id', $u)->get();
        $docs = WorkerDocument::where('worker_id', $u)->get();
        $contracts = ContractReminder::where('worker_id', $u)->get();

        return view('worker.records', compact(
            'histories',
            'skills',
            'docs',
            'contracts'
        ));
    }

    public function store(Request $r)
    {
        $kind = $r->input('kind');
        $u = auth()->id();

        if ($kind === 'history') {
            $d = $r->validate([
                'company_name' => 'required',
                'position' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'description' => 'nullable'
            ]);

            WorkHistory::create($d + ['worker_id' => $u]);

        } elseif ($kind === 'skill') {
            $d = $r->validate([
                'name' => 'required',
                'category' => 'nullable',
                'level' => 'required|in:beginner,intermediate,advanced,expert'
            ]);

            Skill::create($d + ['worker_id' => $u]);

        } elseif ($kind === 'contract') {
            $d = $r->validate([
                'company_name' => 'required',
                'position' => 'nullable',
                'contract_end' => 'required|date',
                'notes' => 'nullable'
            ]);

            ContractReminder::create($d + ['worker_id' => $u]);

        } else {
            abort(422);
        }

        return back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $r, $id)
    {
        $kind = $r->input(
            'kind',
            $r->route()->getAction('kind') ?? null
        );

        $model = $kind === 'history'
            ? WorkHistory::where('worker_id', auth()->id())->findOrFail($id)
            : Skill::where('worker_id', auth()->id())->findOrFail($id);

        $d = $kind === 'history'
            ? $r->validate([
                'company_name' => 'required',
                'position' => 'required',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date',
                'description' => 'nullable'
            ])
            : $r->validate([
                'name' => 'required',
                'category' => 'nullable',
                'level' => 'required|in:beginner,intermediate,advanced,expert'
            ]);

        $model->update($d);

        return back()->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        foreach ([
            WorkHistory::class,
            Skill::class,
            WorkerDocument::class,
            ContractReminder::class
        ] as $m) {

            $x = $m::where('worker_id', auth()->id())->find($id);

            if ($x) {

                if ($x instanceof WorkerDocument) {

                    // CV yang sudah dipakai untuk melamar tidak boleh dihapus.
                    if (
                        strtoupper($x->type) === 'CV' &&
                        JobApplication::where('cv_document_id', $x->id)->exists()
                    ) {
                        return back()->with(
                            'error',
                            'CV sudah digunakan untuk lamaran dan tidak dapat dihapus.'
                        );
                    }

                    // CV disimpan di disk privat.
                    if (strtoupper($x->type) === 'CV') {
                        Storage::disk('local')->delete($x->file_path);
                    } else {
                        // Dokumen lama tetap menggunakan disk public.
                        Storage::disk('public')->delete($x->file_path);
                    }
                }

                $x->delete();
                break;
            }
        }

        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function documents()
    {
        $docs = WorkerDocument::where('worker_id', auth()->id())
            ->latest()
            ->get();

        return view('worker.documents', compact('docs'));
    }

    public function uploadDocument(Request $r)
    {
        $d = $r->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|string|max:60',
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx'
        ]);

        $f = $r->file('file');

        $isCv = strtoupper(trim($d['type'])) === 'CV';

        // CV hanya menerima file PDF.
        if ($isCv) {
            $r->validate([
                'file' => 'required|file|max:10240|mimes:pdf'
            ]);
        }

        // CV disimpan privat, dokumen lainnya tetap public.
        $disk = $isCv ? 'local' : 'public';

        $filePath = $f->store('documents', $disk);

        auth()->user()->documents()->create([
            'title' => $d['title'],
            'type' => $isCv ? 'CV' : $d['type'],
            'file_path' => $filePath,
            'mime_type' => $f->getMimeType(),
            'file_size' => $f->getSize()
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function downloadDocument($id)
    {
        $doc = WorkerDocument::where('worker_id', auth()->id())
            ->whereRaw('UPPER(type) = ?', ['CV'])
            ->findOrFail($id);

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404);
        }

        $filename = Str::slug($doc->title) . '.pdf';

        return Storage::disk('local')->download(
            $doc->file_path,
            $filename
        );
    }

    public function savings()
    {
        $transactions = auth()->user()
            ->transactions()
            ->latest('transaction_date')
            ->paginate(10);

        $balance = auth()->user()
            ->transactions()
            ->selectRaw(
                "SUM(CASE WHEN type='deposit' THEN amount ELSE -amount END) as balance"
            )
            ->value('balance') ?? 0;

        $target = auth()->user()->workerProfile?->savings_target ?? 0;

        return view('worker.savings', compact(
            'transactions',
            'balance',
            'target'
        ));
    }

    public function transaction(Request $r)
    {
        $d = $r->validate([
            'type' => 'required|in:deposit,withdraw',
            'amount' => 'required|numeric|min:1000',
            'description' => 'nullable|string|max:255',
            'transaction_date' => 'required|date'
        ]);

        $u = auth()->user();

        if ($d['type'] === 'withdraw') {
            $bal = $u->transactions()
                ->selectRaw(
                    "SUM(CASE WHEN type='deposit' THEN amount ELSE -amount END) as balance"
                )
                ->value('balance') ?? 0;

            if ($d['amount'] > $bal) {
                return back()->with('error', 'Saldo tidak mencukupi.');
            }
        }

        $u->transactions()->create($d);

        return back()->with('success', 'Transaksi berhasil dicatat.');
    }

    public function target(Request $r)
    {
        $d = $r->validate([
            'savings_target' => 'required|numeric|min:0'
        ]);

        auth()->user()->workerProfile()->updateOrCreate([], $d);

        return back()->with('success', 'Target tabungan diperbarui.');
    }

    public function cv()
    {
        $u = auth()->user();
        $p = $u->workerProfile;

        $histories = WorkHistory::where('worker_id', $u->id)
            ->latest()
            ->get();

        $skills = Skill::where('worker_id', $u->id)->get();

        $docs = WorkerDocument::where('worker_id', $u->id)->get();

        return view('worker.cv', compact(
            'u',
            'p',
            'histories',
            'skills',
            'docs'
        ));
    }

    public function jobs()
    {
        $jobs = JobVacancy::where('is_active', true)
            ->latest()
            ->paginate(10);

        return view('worker.jobs', compact('jobs'));
    }

    public function jobDetail(JobVacancy $vacancy)
    {
        abort_unless($vacancy->is_active, 404);

        $cvDocuments = WorkerDocument::where('worker_id', auth()->id())
            ->whereRaw('UPPER(type) = ?', ['CV'])
            ->latest()
            ->get();

        return view('worker.job-detail', compact(
            'vacancy',
            'cvDocuments'
        ));
    }

    public function apply(Request $r, JobVacancy $vacancy)
    {
        abort_unless($vacancy->is_active, 404);

        $d = $r->validate([
            'cv_document_id' => 'required|integer|exists:worker_documents,id',
            'cover_letter' => 'nullable|string|max:3000'
        ]);

        // Pastikan CV benar-benar milik pekerja yang sedang login.
        $cv = WorkerDocument::where('worker_id', auth()->id())
            ->whereRaw('UPPER(type) = ?', ['CV'])
            ->find($d['cv_document_id']);

        if (!$cv) {
            return back()
                ->withErrors([
                    'cv_document_id' => 'CV tidak valid. Silakan pilih CV milikmu sendiri.'
                ])
                ->withInput();
        }

        // Cegah lamaran ganda dan pertahankan status lamaran sebelumnya.
        $application = JobApplication::firstOrNew([
            'vacancy_id' => $vacancy->id,
            'worker_id' => auth()->id()
        ]);

        if (!$application->exists) {
            $application->status = 'pending';
        }

        $application->cv_document_id = $cv->id;
        $application->cover_letter = $d['cover_letter'] ?? null;
        $application->save();

        return back()->with('success', 'Lamaran berhasil dikirim.');
    }

    public function learning()
    {
        $trainings = Training::where('is_active', true)
            ->latest()
            ->get();

        $protections = Protection::where('is_published', true)
            ->latest()
            ->get();

        return view('worker.learning', compact(
            'trainings',
            'protections'
        ));
    }
}
