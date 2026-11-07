<?php
namespace App\Http\Controllers;
use App\Models\User; use App\Models\WorkerProfile; use App\Models\CompanyProfile; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function showLogin(?string $role=null){return view('auth.login',compact('role'));}
 public function showRegister(string $role){abort_unless(in_array($role,['worker','company']),404);return view('auth.register',compact('role'));}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required','role'=>'required|in:worker,company,admin']); if(!Auth::attempt(['email'=>$data['email'],'password'=>$data['password'],'role'=>$data['role']],$r->boolean('remember'))){return back()->withErrors(['email'=>'Email, password, atau jenis akun tidak sesuai.'])->onlyInput('email');} $r->session()->regenerate(); if(!auth()->user()->is_active && auth()->user()->role!=='admin'){Auth::logout();return back()->with('error','Akun dinonaktifkan.');} return redirect()->route('dashboard')->with('success','Selamat datang di PALLAWA!');}
 public function register(Request $r){$d=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users,email','phone'=>'nullable|string|max:30','password'=>['required','confirmed',Password::min(8)],'role'=>'required|in:worker,company']);$u=User::create($d); if($u->role==='worker')$u->workerProfile()->create();else $u->companyProfile()->create();Auth::login($u);$r->session()->regenerate();return redirect()->route('dashboard')->with('success','Registrasi berhasil. Lengkapi profil Anda.');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login')->with('success','Anda berhasil keluar.');}
}
