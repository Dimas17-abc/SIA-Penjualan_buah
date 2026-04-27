<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkuntansiController extends Controller
{
    public function jurnal()
    {
        // Tampilkan halaman jurnal (placeholder)
        return view('akuntansi.jurnal');
    }

    public function bukuBesar()
    {
        return view('akuntansi.buku-besar');
    }

    public function neraca()
    {
        return view('akuntansi.neraca');
    }

    public function labaRugi()
    {
        return view('akuntansi.laba-rugi');
    }

    
}