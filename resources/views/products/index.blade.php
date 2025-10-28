@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <h4>Add New Product</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-2">
                <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Product Name" required></div>
                <div class="col-md-2"><input type="text" name="code" class="form-control" placeholder="Code (e.g. P001)" required></div>
                <div class="col-md-2">
                    <select name="category_id" class="form-select" required>
                        <option value="">Category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="unit_id" class="form-select" required>
                        <option value="">Unit</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="number" step="0.01" name="sale_price" class="form-control" placeholder="Sale Price" required></div>
                <div class="col-md-1"><input type="file" name="image" class="form-control form-control-sm"></div>
                <div class="col-md-1"><button type="submit" class="btn btn-primary">Add</button></div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Product List ({{ $products->count() }})</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>
                            @if($p->image)
                                <img src="{{ asset('storage/' . $p->image) }}" width="80" height="100%" class="rounded">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->code }}</td>
                        <td>{{ $p->category->name }}</td>
                        <td>{{ $p->unit->name }}</td>
                        <td>{{ $p->sale_price }} BDT</td>
                        <td>
                            <span class="{{ $p->stock < 5 ? 'text-danger fw-bold' : '' }}">
                                {{ $p->stock }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                            </form>

                            <button type="button" class="btn btn-sm btn-info mt-1" data-bs-toggle="modal" data-bs-target="#stockModal{{ $p->id }}">Stock</button>
                        </td>
                    </tr>


                    <div class="modal fade" id="stockModal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5>Adjust Stock: {{ $p->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('products.adjust-stock', $p) }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label>Type</label>
                                            <select name="type" class="form-select" required>
                                                <option value="add">Add Stock</option>
                                                <option value="reduce">Reduce Stock</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label>Quantity</label>
                                            <input type="number" name="quantity" class="form-control" min="1" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
