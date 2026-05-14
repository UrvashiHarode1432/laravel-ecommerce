@extends('admin.layouts.app')
@section('content')
    <h2>Add Product</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Category</label>
        <select name="category_id" class="form-control">
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br>

        <input type="text" name="name" class="form-control" placeholder="Product Name">

        <br>

        <input type="text" name="slug" class="form-control" placeholder="Slug">

        <br>

        <textarea name="description" class="form-control" placeholder="Description" cols="30" rows="10"></textarea>

        <br>

        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price">

        <br>

        <input type="number" name="stock" class="form-control" placeholder="Stock">

        <br>

        <input type="file" name="image" class="form-control">

        <br>

        <button type="submit" class="btn btn-primary">
            Save Product
        </button>
    </form>
@endsection
