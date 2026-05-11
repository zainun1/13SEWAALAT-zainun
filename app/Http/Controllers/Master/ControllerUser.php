<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelUser;
use Illuminate\Support\Facades\Hash;

class ControllerUser extends Controller
{
    public function index()
    {
        $data = ModelUser::all();
        return view('user.user.index', compact('data'));
    }

    public function create()
    {
        return view('user.user.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:user,username',
        'password' => 'required',
        'role' => 'required'
    ]);

    ModelUser::create([
        'nama' => $request->nama,
        'username' => $request->username,
        'password' => bcrypt($request->password),
        'role' => $request->role
    ]);

    return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
}

    public function edit($id)
    {
        $data = ModelUser::findOrFail($id);
        return view('user.user.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = ModelUser::findOrFail($id);

      $data->update([
    'nama' => $request->nama,
    'username' => $request->username,
    'role' => $request->role
]);

        return redirect()->route('user.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = ModelUser::findOrFail($id);
        $data->delete();

        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }
}