@extends('layouts.app')

@section('content')
<div class="container">

<h4>Matriks Normalisasi</h4>
<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>Alternatif</th>
            @foreach(current($R) as $c => $v)
                <th>C{{ $loop->iteration }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($R as $alt => $row)
        <tr>
            <td>A{{ $loop->iteration }}</td>
            @foreach($row as $v)
                <td>{{ number_format($v, 2) }}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>


</div>
@endsection
