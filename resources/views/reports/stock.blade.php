@extends('layouts.app')

@section('content')
<h3>Stock Report</h3>
<table class="table table-bordered">
    <thead><tr><th>Product</th><th>Code</th><th>Stock</th><th>Status</th></tr></thead>
    <tbody>
        @foreach($products as $p)
        <tr class="{{ $p->stock < 5 ? 'bg-warning' : '' }}">
            <td>{{ $p->name }}</td>
            <td>{{ $p->code }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                @if($p->stock < 5)
                    <span class="badge bg-danger">Low Stock</span>
                @else
                    <span class="badge bg-success">OK</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
