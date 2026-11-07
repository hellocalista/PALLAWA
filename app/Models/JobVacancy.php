<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobVacancy extends Model {
 protected $fillable=['company_id','title','location','job_type','salary_min','salary_max','description','requirements','required_workers','is_active'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function company(){return $this->belongsTo(User::class,'company_id');} public function applications(){return $this->hasMany(JobApplication::class,'vacancy_id');}
}
