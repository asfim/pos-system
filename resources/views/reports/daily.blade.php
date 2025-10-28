@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daily Sales Report – {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</h3>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Sales</h5>
                    <h4>{{ number_format($totalSales, 2) }} BDT</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Discount</h5>
                    <h4>{{ number_format($totalDiscount, 2) }} BDT</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Tax</h5>
                    <h4>{{ number_format($totalTax, 2) }} BDT</h4>
                </div>
            </div>
        </div>
         <div class="col-md-3">
            <div class="card text-bg-secondary">
                <div class="card-body">
                    <h5>TotalDue</h5>
                    <h4>{{ $totaldue }} BDT</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 p-2">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5>Net Revenue</h5>
                    <h4>{{ number_format($totalSales - $totalDiscount + $totalTax, 2) }} BDT</h4>
                </div>
            </div>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Subtotal</th>
                <th>Discount</th>
                <th>Tax</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Method</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $s)
            <tr>
                <td>#{{ $s->id }}</td>
                <td>{{ optional($s->customer)->name ?? 'Walk-in' }}</td>
                <td>{{ number_format($s->subtotal, 2) }}</td>
                <td>{{ number_format($s->discount, 2) }}</td>
                <td>{{ number_format($s->tax, 2) }}</td>
                <td>{{ number_format($s->total_amount, 2) }}</td>
                <td>{{ number_format($s->paid, 2) }}</td>
                <td>{{ ucfirst($s->payment_method) }}</td>
                <td>{{ $s->created_at->format('h:i A') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No sales found for this date.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <form method="GET" class="mt-3">
        <div class="row">
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter by Date</button>
            </div>
        </div>
    </form>
</div>
@endsection
