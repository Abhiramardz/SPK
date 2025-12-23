@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Nilai Vendor</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('nilai.update', $alternatif->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Vendor --}}
            <div class="mb-3">
                <label class="form-label">Vendor</label>
                <input type="text"
                    class="form-control"
                    value="{{ $alternatif->nama_vendor }}"
                    readonly>
            </div>

            {{-- Nilai Kriteria --}}
            <h5 class="mt-4">Nilai Kriteria</h5>

            @foreach($kriteria as $k)
                <div class="mb-3">
                    <label class="form-label">{{ $k->nama }}</label>
                    <input
                        type="number"
                        step="0.01"
                        name="nilai[{{ $k->id }}]"
                        class="form-control"
                        value="{{ $nilai[$k->id]->nilai ?? '' }}"
                        required
                    >
                </div>
            @endforeach

            <div class="mt-4">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
