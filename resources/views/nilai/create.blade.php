@extends('layouts.app')

@section('content')
<h3>Tambah Nilai Alternatif</h3>

<form action="{{ route('nilai.store') }}" method="POST">
    @csrf

    {{-- Pilih Vendor --}}
    <div class="mb-3">
        <label class="form-label">Pilih Vendor</label>
        <select name="alternatif_id" class="form-control" required>
            <option value="">-- Pilih Vendor --</option>
            @foreach($alternatif as $a)
                <option value="{{ $a->id }}">{{ $a->nama_vendor }}</option>
            @endforeach
        </select>
    </div>

    {{-- Input Nilai per Kriteria --}}
    <h5>Nilai Kriteria</h5>

    @foreach($kriteria as $k)
        <div class="mb-3">
            <label class="form-label">
                {{ $k->nama }}
            </label>

            {{-- kirim kriteria_id --}}
            <input type="hidden" name="kriteria_id[]" value="{{ $k->id }}">

            {{-- nilai --}}
            <input 
                type="number" 
                step="0.01" 
                name="nilai[]" 
                class="form-control" 
                placeholder="Masukkan nilai {{ $k->nama }}"
                required
            >
        </div>
    @endforeach

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
