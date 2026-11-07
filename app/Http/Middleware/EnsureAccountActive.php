<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class EnsureAccountActive { public function handle(Request $request, Closure $next): Response { if($request->user() && !$request->user()->is_active && $request->user()->role!=='admin'){ auth()->logout(); return redirect()->route('login')->with('error','Akun Anda sedang dinonaktifkan.'); } return $next($request); } }
