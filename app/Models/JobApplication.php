<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobApplication extends Model {
 protected $fillable=['vacancy_id','worker_id','status','cover_letter'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function vacancy(){return $this->belongsTo(JobVacancy::class,'vacancy_id');} public function worker(){return $this->belongsTo(User::class,'worker_id');}
}
