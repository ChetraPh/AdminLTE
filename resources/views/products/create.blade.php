@extends('adminlte::page')

@section('content_header')
<div class="container">
    <h1>Create New Product</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Name (EN)</label>
            <input type="text" name="name_en" class="form-control" value="{{ old('name_en') }}" required>
        </div>
        <div class="form-group">
            <label>Name (KH)</label>
            <input type="text" name="name_kh" class="form-control" value="{{ old('name_kh') }}" required>
        </div>
        <div class="form-group">
            <label>Category ID</label>
            <input type="number" name="category_id" class="form-control" value="{{ old('category_id') }}" required>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="qty" class="form-control" value="{{ old('qty') }}" required>
        </div>
        <div class="form-group">
            <label>Unit Price</label>
            <input type="number" step="0.01" name="unit_price" class="form-control" value="{{ old('unit_price') }}" required>
        </div>
        <div class="form-group">
            <label>Discount (%)</label>
            <input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount') }}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success mt-3">Create Product</button>
    </form>
</div>
@endsection
