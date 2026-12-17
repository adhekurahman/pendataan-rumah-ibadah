<?php

namespace App\Http\Controllers;

use App\Models\RumahIbadah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RumahIbadahController extends Controller
{
    public function index()
    {
        $data = RumahIbadah::with(['pembuat', 'pengurus'])->latest()->get();
        return view('rumah_ibadah.index', compact('data'));
    }

    public function create()
    {
        $users = User::all();
        return view('rumah_ibadah.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pengurus_id' => 'required|exists:users,id',
            'jenis_ibadah' => 'required',
            'nama_rumah_ibadah' => 'required',
            'provinsi' => 'required',
            'kota' => 'required',
            'alamat' => 'required',
            'kapasitas' => 'required|numeric',
            'status' => 'required',
        ]);

        $data['created_by'] = Auth::id();
        RumahIbadah::create($data);

        return redirect()->route('rumah-ibadah.index')->with('sukses', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $item = RumahIbadah::findOrFail($id);
        $users = User::all();
        return view('rumah_ibadah.edit', compact('item', 'users'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'pengurus_id' => 'required|exists:users,id',
            'jenis_ibadah' => 'required',
            'nama_rumah_ibadah' => 'required',
            'provinsi' => 'required',
            'kota' => 'required',
            'alamat' => 'required',
            'kapasitas' => 'required|numeric',
            'status' => 'required',
        ]);

        RumahIbadah::findOrFail($id)->update($data);

        return redirect()->route('rumah-ibadah.index')->with('sukses', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        RumahIbadah::findOrFail($id)->delete();
        return redirect()->route('rumah-ibadah.index')->with('sukses', 'Data berhasil dihapus');
    }
}
