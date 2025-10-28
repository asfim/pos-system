@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Product</h3>
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-2">
            <div class="col-md-3"><input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required></div>
            <div class="col-md-2"><input type="text" name="code" class="form-control" value="{{ old('code', $product->code) }}" required></div>
            <div class="col-md-2">
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="unit_id" class="form-select" required>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}" {{ $u->id == $product->unit_id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" required></div>
            <div class="col-md-1">
                <input type="file" name="image" class="form-control form-control-sm">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="40" class="mt-1">
                @endif
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
