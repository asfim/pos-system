@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Product Sales Rank (Top 20)</h3>

    <form method="GET" class="row mb-4">
        <div class="col-md-4">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date', now()->subDays(30)->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date', today()->toDateString()) }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Code</th>
                    <th>Total Sold (Qty)</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->total_sold ?? 0 }}</td>
                    <td>{{ number_format($product->total_revenue ?? 0, 2) }} BDT</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No sales data found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
