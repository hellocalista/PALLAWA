<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WorkerDocument extends Model {
 protected $table = 'worker_documents';
 protected $fillable=['worker_id','title','type','file_path','mime_type','file_size'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function worker(){return $this->belongsTo(User::class,'worker_id');}
}
