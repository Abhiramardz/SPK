<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $data = Kriteria::all();

        // TOTAL BOBOT ASLI (MEMANG 0.99)
        $totalBobotAsli = $data->sum('bobot');

        // NORMALISASI BOBOT
        foreach ($data as $k) {
            $k->bobot_normalized = round($k->bobot / $totalBobotAsli, 2);
        }

        // TOTAL SETELAH NORMALISASI (INI YANG BENAR UNTUK SAW)
        $totalBobot = round(
            collect($data)->sum('bobot_normalized'),
            2
        );

         $isKonsisten = ($totalBobot >= 0.99 && $totalBobot <= 1.01);

        return view('kriteria.index', compact(
            'data',
            'totalBobot',
            'isKonsisten'
        ));
    }


    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required',
            'bobot' => 'required|numeric|min:0',
            'jenis' => 'required|in:benefit,cost',
        ]);

        Kriteria::create([
            'nama'  => $request->nama,
            'bobot' => $request->bobot,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'  => 'required',
            'bobot' => 'required|numeric|min:0',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kriteria::findOrFail($id)->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }


}