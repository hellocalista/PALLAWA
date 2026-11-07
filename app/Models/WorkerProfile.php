<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WorkerProfile extends Model {
 protected $fillable=['user_id','city','job_type','education','bio','photo','savings_target'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function user(){return $this->belongsTo(User::class);}
}
