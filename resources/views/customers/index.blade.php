@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header"><h4>Add Customer</h4></div>
    <div class="card-body">
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            <div class="row g-2">
                <div class="col"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                <div class="col"><input type="text" name="phone" class="form-control" placeholder="Phone"></div>
                <div class="col"><input type="email" name="email" class="form-control" placeholder="Email"></div>
                <div class="col"><button type="submit" class="btn btn-success">Add</button></div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h5>Customers</h5></div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Due</th></tr></thead>
            <tbody>
                @foreach($customers as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->phone ?? 'N/A' }}</td>
                    <td>{{ $c->email ?? 'N/A' }}</td>
                    <td>{{ number_format($c->due, 2) }} BDT</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
