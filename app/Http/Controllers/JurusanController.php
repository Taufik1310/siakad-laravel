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

    public function exportCsv()
    {
        $fileName = 'jurusan.csv';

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
                'Nama Jurusan',
                'Akreditasi'
            ], ';');

            $jurusan = Jurusan::all();

            foreach ($jurusan as $item) {
                fputcsv($file, [
                    $item->nama_jurusan,
                    $item->akreditasi
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // PRINT PDF
    public function print()
    {
        $jurusan = Jurusan::all();

        return view('jurusan.print', compact('jurusan'));
    }

    // EXPORT EXCEL
    public function exportExcel()
    {
        $jurusan = Jurusan::all();

        return response()
            ->view('jurusan.excel', compact('jurusan'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="jurusan.xls"');
    }
}
