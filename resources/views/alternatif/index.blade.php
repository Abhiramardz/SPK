@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Alternatif (Vendor ATK)</h3>
    <a href="{{ route('alternatif.create') }}" class="btn btn-primary">+ Tambah Vendor</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Vendor</th>
            <th width="150px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a->nama_vendor }}</td>
            <td>
                <a href="{{ route('alternatif.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('alternatif.destroy', $a->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
