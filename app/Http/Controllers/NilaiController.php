<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Kriteria;
use App\Models\Alternatif;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::with('alternatif', 'kriteria')->get();
        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $kriteria   = Kriteria::all();
        $alternatif = Alternatif::all();

        return view('nilai.create', compact('kriteria', 'alternatif'));
    }

    public function store(Request $request)
    {
        // VALIDASI UNTUK ARRAY
        $request->validate([
            'alternatif_id'      => 'required',
            'kriteria_id'        => 'required|array',
            'kriteria_id.*'      => 'required|exists:kriteria,id',
            'nilai'              => 'required|array',
            'nilai.*'            => 'required|numeric'
        ]);

        // SIMPAN NILAI PER KRITERIA
        foreach ($request->kriteria_id as $index => $kriteriaId) {
            Nilai::create([
                'alternatif_id' => $request->alternatif_id,
                'kriteria_id'   => $kriteriaId,
                'nilai'         => $request->nilai[$index],
            ]);
        }

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Semua nilai berhasil ditambahkan');
    }

    public function edit($alternatif_id)
{
    $alternatif = Alternatif::findOrFail($alternatif_id);
    $kriteria   = Kriteria::all();

    $nilai = Nilai::where('alternatif_id', $alternatif_id)
        ->get()
        ->keyBy('kriteria_id');

    return view('nilai.edit', compact('alternatif', 'kriteria', 'nilai'));
}

public function update(Request $request, $alternatif_id)
{
    $request->validate([
        'nilai'   => 'required|array',
        'nilai.*' => 'required|numeric',
    ]);

    foreach ($request->nilai as $kriteria_id => $value) {
        Nilai::updateOrCreate(
            [
                'alternatif_id' => $alternatif_id,
                'kriteria_id'   => $kriteria_id,
            ],
            [
                'nilai' => $value
            ]
        );
    }

    return redirect()->route('nilai.index')
        ->with('success', 'Nilai berhasil diperbarui');
}

    public function destroy($id)
    {
        Nilai::findOrFail($id)->delete();

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus');
    }
}
