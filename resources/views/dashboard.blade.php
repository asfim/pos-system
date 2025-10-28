{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

@extends('layouts.app')

@section('content')

<h3 class="mb-4 fw-bold text-primary">Dashboard Summary</h3>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary shadow">
            <div class="card-body">
                <h5>Total Products</h5>
                <h3>{{ $productCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success shadow">
            <div class="card-body">
                <h5>Total Sales</h5>
                <h3>{{ number_format($totalSales, 2) }} BDT</h3>
            </div>
        </div>
    </div>

     <div class="col-md-3">
        <div class="card text-bg-secondary shadow">
            <div class="card-body">
                <h5>Total Due</h5>
                <h3>{{ $totaldue }} BDT</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning shadow">
            <div class="card-body">
                <h5>Total Customers</h5>
                <h3>{{ $customerCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-danger shadow">
            <div class="card-body">
                <h5>Total Suppliers</h5>
                <h3>{{ $supplierCount }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow">
    <div class="card-header fw-bold">
        Sales Report
    </div>
    <div class="card-body">
        <canvas id="salesChart"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                label: 'Sales ($)',
                data: [1200,2300,1800,2500,3100,2900],
                borderWidth: 3,
                borderColor: '#0d6efd'
            }]
        }
    });
</script>
@endpush
