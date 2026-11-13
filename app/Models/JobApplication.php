<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'vacancy_id',
        'worker_id',
        'cv_document_id',
        'status',
        'cover_letter',
    ];

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'vacancy_id');
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function cvDocument()
    {
        return $this->belongsTo(WorkerDocument::class, 'cv_document_id');
    }
}
