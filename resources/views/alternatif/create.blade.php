@extends('layouts.app')

@section('content')
<h3>Tambah Vendor / Alternatif</h3>

<form action="{{ route('alternatif.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Vendor</label>
        <input type="text" name="nama_vendor" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
