<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Testimoni;
use Illuminate\Http\Request;

class LandingController extends Controller
{
         public function index(){
            $produks = Produk::query()
            ->orderBy('nama_produk')
            ->get(['id', 'nama_produk', 'harga', 'img']);

        $testimoni = Testimoni::select('nama_pasangan','testimoni')->latest()->get();

        return view('landing',compact('produks','testimoni'));
         }
}
