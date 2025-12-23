@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kriteria</h3>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
        + Tambah Kriteria
    </a>
</div>

{{-- ALERT SUCCESS --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

{{-- CEK KONSISTENSI BOBOT --}}
@if(!$isKonsisten)
<div class="alert alert-danger">
    ⚠ <strong>Bobot tidak konsisten</strong><br>
    Total bobot harus mendekati <b>1.00</b>
</div>
@else
<div class="alert alert-success">
    ✔ <strong>Bobot valid</strong>
</div>
@endif




<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr class="text-center">
            <th width="60">No</th>
            <th>Nama Kriteria</th>
            <th width="120">Bobot</th>
            <th width="120">Jenis</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $k)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $k->nama }}</td>
            <td class="text-center">{{ number_format($k->bobot_normalized, 2) }}</td>
            <td class="text-center">
                <span class="badge {{ $k->jenis == 'benefit' ? 'bg-success' : 'bg-danger' }}">
                    {{ ucfirst($k->jenis) }}
                </span>
            </td>
            <td class="text-center">
                <a href="{{ route('kriteria.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- TOMBOL KE HASIL SAW --}}
<div class="mt-3 text-end">
    @if($isKonsisten)
        <a href="{{ route('hasil') }}" class="btn btn-success">
            Lihat Hasil SAW
        </a>
    @else
        <button class="btn btn-success" disabled>
            Lihat Hasil SAW
        </button>
    @endif
</div>

@endsection