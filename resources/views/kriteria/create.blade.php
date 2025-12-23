@extends('layouts.app')

@section('content')
<h3>Tambah Kriteria</h3>

<form action="{{ route('kriteria.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Kriteria</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Bobot</label>
        <input type="number" step="0.01" name="bobot" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-control" required>
            <option value="benefit">Benefit</option>
            <option value="cost">Cost</option>
        </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
