<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Training extends Model {
 protected $fillable=['title','provider','location','schedule','description','registration_url','is_active'];
 protected function casts(): array { return ['start_date'=>'date','end_date'=>'date','contract_end'=>'date','transaction_date'=>'date','schedule'=>'datetime','is_active'=>'boolean','is_published'=>'boolean','verification_requested_at'=>'datetime']; }
 
}
