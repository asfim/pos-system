@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header"><h4>Add Supplier</h4></div>
    <div class="card-body">
        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf
            <div class="row g-2">
                <div class="col"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                <div class="col"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
                <div class="col"><input type="text" name="address" class="form-control" placeholder="Supplier Shop name"></div>
                <div class="col"><button type="submit" class="btn btn-info">Add</button></div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h5>Suppliers</h5></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead><tr><th>Name</th><th>Phone</th><th>Supplier Shop name</th></tr></thead>
            <tbody>
                @foreach($suppliers as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->phone ?? 'N/A' }}</td>
                    <td>{{ $s->address ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
