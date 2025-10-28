<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fa; }
        .sidebar {
            height: 100vh;
            width: 250px;
            background: #212529;
            color: #fff;
            position: fixed;
        }
        .sidebar a {
            color: #ddd;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #0d6efd;
            color: #fff;
        }
        .content {
            margin-left: 250px;
            padding: 25px;
        }
    </style>

</head>
<body>

<div class="sidebar">
    <h4 class="text-center py-3">POS System</h4>
   <a href="{{ route('dashboard') }}">Dashboard</a>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('pos') }}">POS</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('categories.index') }}">Category</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('suppliers.index') }}">Suppliers</a>
        <a href="{{ route('purchase.create') }}">Purchase</a>
        <a href="{{ route('reports.daily') }}">Reports</a>
    @else
    <a href="{{ route('pos') }}">POS</a>
   @endif


    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn w-100 text-start text-danger p-3 border-0 bg-transparent">
            Logout
        </button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
