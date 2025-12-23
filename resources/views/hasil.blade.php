@extends('layouts.app')

@section('content')

{{-- ================= TOP 3 ================= --}}
@if(count($hasil) >= 1)
<div class="row mb-4 text-center">

    @if(isset($hasil[0]))
    <div class="col-md-4 mb-3">
        <div class="card shadow border-warning h-100">
            <div class="card-header bg-warning fw-bold">🥇 Peringkat 1</div>
            <div class="card-body">
                <h5 class="fw-bold">{{ $hasil[0]['alternatif'] }}</h5>
                <p class="mb-0">SAW Score</p>
                <h5 class="text-primary">
                    {{ number_format($hasil[0]['nilai'], 4) }}
                </h5>
            </div>
        </div>
    </div>
    @endif

    @if(isset($hasil[1]))
    <div class="col-md-4 mb-3">
        <div class="card shadow border-secondary h-100">
            <div class="card-header bg-secondary text-white fw-bold">🥈 Peringkat 2</div>
            <div class="card-body">
                <h5 class="fw-bold">{{ $hasil[1]['alternatif'] }}</h5>
                <p class="mb-0">SAW Score</p>
                <h5 class="text-primary">
                    {{ number_format($hasil[1]['nilai'], 4) }}
                </h5>
            </div>
        </div>
    </div>
    @endif

    @if(isset($hasil[2]))
    <div class="col-md-4 mb-3">
        <div class="card shadow border-dark h-100">
            <div class="card-header bg-dark text-white fw-bold">🥉 Peringkat 3</div>
            <div class="card-body">
                <h5 class="fw-bold">{{ $hasil[2]['alternatif'] }}</h5>
                <p class="mb-0">SAW Score</p>
                <h5 class="text-primary">
                    {{ number_format($hasil[2]['nilai'], 4) }}
                </h5>
            </div>
        </div>
    </div>
    @endif

</div>
@endif

{{-- ================= TABEL RANKING ================= --}}
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4>Hasil Perhitungan SPK (SAW)</h4>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Peringkat</th>
                    <th>Vendor</th>
                    <th>SAW Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil as $row)
                <tr class="{{ $loop->first ? 'table-warning' : '' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row['alternatif'] }}</td>
                    <td>{{ number_format($row['nilai'], 4) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
