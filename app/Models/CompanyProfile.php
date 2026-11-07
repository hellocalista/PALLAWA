<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CompanyProfile extends Model {
 protected $fillable=['user_id','industry','phone','address','city','website','description','logo','verification_status','verification_requested_at'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 public function user(){return $this->belongsTo(User::class);}
}
