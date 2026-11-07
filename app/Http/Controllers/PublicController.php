<?php
namespace App\Http\Controllers;use App\Models\{Training,Protection};
class PublicController extends Controller{public function trainings(){ $items=Training::where('is_active',true)->latest()->paginate(12);return view('public.list',['items'=>$items,'heading'=>'Program Pelatihan']);}public function protections(){ $items=Protection::where('is_published',true)->latest()->paginate(12);return view('public.list',['items'=>$items,'heading'=>'Perlindungan Pekerja']);}}
