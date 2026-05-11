<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelKategori;
use Illuminate\Support\Str;

class ControllerKategori extends Controller
{
    public function index()
    {
        $data = ModelKategori::all();
        return view('user.kategori.index', compact('data'));
    }

    public function create()
    {
        return view('user.kategori.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required'
    ]);

    ModelKategori::create([
        'nama' => $request->nama,
        'slug' => Str::slug($request->nama)
    ]);

    return redirect()->route('kategori.index')->with('success', 'Berhasil tambah');
}

    public function edit($id)
    {
        $data = ModelKategori::findOrFail($id);
        return view('user.kategori.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $data = ModelKategori::findOrFail($id);

        $data->update([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori)
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        $data = ModelKategori::findOrFail($id);
        $data->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Berhasil hapus');
    }
}