@extends('layouts.app')

@section('content')
<h3>Edit Kriteria</h3>

<form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kriteria</label>
        <input type="text" name="nama" value="{{ $kriteria->nama }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Bobot</label>
        <input type="number" step="0.01" name="bobot" value="{{ $kriteria->bobot }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-control" required>
            <option value="benefit" {{ $kriteria->jenis == 'benefit' ? 'selected' : '' }}>Benefit</option>
            <option value="cost" {{ $kriteria->jenis == 'cost' ? 'selected' : '' }}>Cost</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
