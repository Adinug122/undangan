<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class PreviewController extends Controller
{
    public function show(Produk $produk)
    {
        return view('preview', [
            'produk' => $produk,
            'img' => Storage::disk('public')->url($produk->img),
        ]);
    }
}
