<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;use App\Models\{User,CompanyProfile,JobVacancy,Training,Protection,JobApplication};
class AdminController extends Controller {
 public function index(){return view('admin.dashboard',['users'=>User::count(),'companies'=>User::where('role','company')->count(),'vacancies'=>JobVacancy::count(),'pending'=>CompanyProfile::where('verification_status','pending')->count()]);}
 public function users(){ $users=User::latest()->paginate(20);return view('admin.users',compact('users')); }
 public function toggleUser(User $user){abort_if($user->role==='admin',403);$user->update(['is_active'=>!$user->is_active]);return back()->with('success','Status akun diperbarui.');}
 public function companies(){ $companies=CompanyProfile::with('user')->latest()->paginate(20);return view('admin.companies',compact('companies')); }
 public function verifyCompany(Request $r,CompanyProfile $company){$d=$r->validate(['status'=>'required|in:verified,rejected']);$company->update(['verification_status'=>$d['status']]);return back()->with('success','Status verifikasi perusahaan diperbarui.');}
 public function indexVacancies(){return view('admin.vacancies',['vacancies'=>JobVacancy::latest()->paginate(20)]);}
 public function store(Request $r){$type=$r->input('type');if($type==='vacancy'){$d=$r->validate(['title'=>'required','location'=>'required','job_type'=>'required','description'=>'required','requirements'=>'nullable','salary_min'=>'nullable|numeric','salary_max'=>'nullable|numeric']);JobVacancy::create($d+['company_id'=>null]);}elseif($type==='training'){$d=$r->validate(['title'=>'required','provider'=>'nullable','location'=>'nullable','schedule'=>'nullable|date','description'=>'nullable','registration_url'=>'nullable|url']);Training::create($d);}elseif($type==='protection'){$d=$r->validate(['title'=>'required','category'=>'nullable','content'=>'required']);Protection::create($d);}else abort(422);return back()->with('success','Data berhasil ditambahkan.');}
 public function destroy(Request $request,$id){$type=$request->route()->getAction('type') ?? $request->input('type');$m=match($type){'vacancy'=>JobVacancy::class,'training'=>Training::class,'protection'=>Protection::class,default=>null};abort_unless($m,422);$m::findOrFail($id)->delete();return back()->with('success','Data berhasil dihapus.');}
}
