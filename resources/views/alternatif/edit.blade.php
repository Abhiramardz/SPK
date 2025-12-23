@extends('layouts.app')

@section('content')
<h3>Edit Vendor / Alternatif</h3>

<form action="{{ route('alternatif.update', $alt->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Vendor</label>
        <input type="text" name="nama_vendor" value="{{ $alt->nama_vendor }}" class="form-control" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
