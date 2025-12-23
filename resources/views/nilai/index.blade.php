@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Nilai Alternatif</h3>
    <a href="{{ route('nilai.create') }}" class="btn btn-primary">+ Tambah Nilai</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Vendor</th>

            {{-- Header Kriteria --}}
            @foreach($nilai->pluck('kriteria')->unique('id') as $k)
                <th>{{ $k->nama }}</th>
            @endforeach

            <th width="80px">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($nilai->groupBy('alternatif_id') as $alternatifId => $groupNilai)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $groupNilai->first()->alternatif->nama_vendor }}</td>

            {{-- Isi Nilai per Kriteria --}}
            @foreach($nilai->pluck('kriteria')->unique('id') as $k)
                @php
                    $n = $groupNilai->where('kriteria_id', $k->id)->first();
                @endphp
                <td>{{ $n ? $n->nilai : '-' }}</td>
            @endforeach

            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('nilai.edit', $alternatifId) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                    </a>

            <form action="{{ route('nilai.destroy', $groupNilai->first()->id) }}"
            method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus semua nilai vendor ini?')">
                Hapus
            </button>
            </form>
            </div>
        </td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection
