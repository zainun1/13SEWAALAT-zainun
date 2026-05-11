<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class LandingController extends Controller
{
    public function home()
    {
        return view('landing.home');
    }

    public function kategoriList()
    {
        $kategori = Kategori::all();
        return view('landing.kategori', compact('kategori'));
    }

    public function kategori($slug)
    {
        return view('landing.kategori'); // nanti bisa dikembangkan
    }

    public function detail($slug)
    {
        return view('landing.detailartikel');
    }

    public function tag($tag)
    {
        return view('landing.tag');
    }

    public function tentang()
    {
        return view('landing.tentang');
    }

    public function kontak()
    {
        return view('landing.kontak');
    }

    public function daftarIsi()
    {
        return view('landing.daftarisi');
    }
}