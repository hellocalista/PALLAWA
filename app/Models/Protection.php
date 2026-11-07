<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Protection extends Model {
 protected $fillable=['title','category','content','is_published'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 
}
