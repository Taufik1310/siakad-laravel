<?php

namespace App\Http\Controllers;

use App\Models\{Matakuliah, Jurusan};
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mataKuliah = MataKuliah::with('jurusan')
            ->when($search, function ($query, $search) {
                return $query->where('nama_matakuliah', 'like', "%$search%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('matakuliah.index', compact('mataKuliah', 'search'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('matakuliah.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_matakuliah' => 'required',
            'sks' => 'required|integer',
            'id_jurusan' => 'required'
        ]);

        MataKuliah::create($request->all());

        return redirect()->route('matakuliah.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(MataKuliah $matakuliah)
    {
        $jurusan = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusan'));
    }

    public function update(Request $request, MataKuliah $matakuliah)
    {
        $request->validate([
            'nama_matakuliah' => 'required',
            'sks' => 'required|integer',
            'id_jurusan' => 'required'
        ]);

        $matakuliah->update($request->all());

        return redirect()->route('matakuliah.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
