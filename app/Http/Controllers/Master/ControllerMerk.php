<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelMerk;

class ControllerMerk extends Controller
{
    public function index()
    {
        $data = ModelMerk::all();
        return view('user.merk.index', compact('data'));
    }

    public function create()
    {
        return view('user.merk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_merk' => 'required'
        ]);

        ModelMerk::create([
            'nama_merk' => $request->nama_merk
        ]);

        return redirect()->route('merk.index')->with('success', 'Berhasil tambah merk');
    }

    public function edit($id)
    {
        $data = ModelMerk::findOrFail($id);
        return view('user.merk.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_merk' => 'required'
        ]);

        $data = ModelMerk::findOrFail($id);
        $data->update([
            'nama_merk' => $request->nama_merk
        ]);

        return redirect()->route('merk.index')->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        $data = ModelMerk::findOrFail($id);
        $data->delete();

        return redirect()->route('merk.index')->with('success', 'Berhasil hapus');
    }
}