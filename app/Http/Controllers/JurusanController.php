<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jurusan = Jurusan::when($search, function ($query, $search) {
            return $query->where('nama_jurusan', 'like', "%$search%");
        })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('jurusan.index', compact('jurusan', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required',
            'akreditasi' => 'required|in:A,B,C'
        ]);

        Jurusan::create($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required'
        ]);

        $jurusan->update($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return redirect()->route('jurusan.index')->with('success', 'Data berhasil dihapus');
    }
}
