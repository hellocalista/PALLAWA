<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SavingsTransaction extends Model {
 protected $fillable=['worker_id','type','amount','description','transaction_date'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function worker(){return $this->belongsTo(User::class,'worker_id');}
}
