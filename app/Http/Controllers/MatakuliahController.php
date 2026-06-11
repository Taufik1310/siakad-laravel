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

    public function exportCsv()
    {
        $fileName = 'matakuliah.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Tambahkan BOM UTF-8 agar Excel membaca karakter dengan benar
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header kolom
            fputcsv($file, [
                'Nama Matakuliah',
                'SKS',
                'Nama Jurusan'
            ], ';');

            $mataKuliah = MataKuliah::with('jurusan')->get();

            foreach ($mataKuliah as $item) {
                fputcsv($file, [
                    $item->nama_matakuliah,
                    $item->sks,
                    $item->jurusan->nama_jurusan
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // PRINT PDF
    public function print()
    {
        $mataKuliah = MataKuliah::with('jurusan')->get();

        return view('matakuliah.print', compact('mataKuliah'));
    }

    // EXPORT EXCEL
    public function exportExcel()
    {
        $mataKuliah = MataKuliah::with('jurusan')->get();

        return response()
            ->view('matakuliah.excel', compact('mataKuliah'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="matakuliah.xls"');
    }
}
