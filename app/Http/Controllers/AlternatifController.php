<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $data = Alternatif::all();
        return view('alternatif.index', compact('data'));
    }

    public function create()
    {
        return view('alternatif.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_vendor' => 'required']);
        Alternatif::create($request->all());
        return redirect()->route('alternatif.index')->with('success','Alternatif berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alt = Alternatif::findOrFail($id);
        return view('alternatif.edit', compact('alt'));
    }

    public function update(Request $request, $id)
    {
        $alt = Alternatif::findOrFail($id);
        $alt->update($request->all());
        return redirect()->route('alternatif.index')->with('success','Alternatif berhasil diperbarui');
    }

    public function destroy($id)
    {
        Alternatif::findOrFail($id)->delete();
        return redirect()->route('alternatif.index')->with('success','Alternatif dihapus');
    }
}
