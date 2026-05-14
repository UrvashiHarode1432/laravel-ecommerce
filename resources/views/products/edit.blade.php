@extends('admin.layouts.app')

@section('content')

    <h2>Edit Product</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')

        <label>Category</label>

        <select name="category_id" class="form-control">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br>

        <input type="text" name="name" class="form-control" value="{{ $product->name }}">

        <br>

        <input type="text" name="slug" class="form-control" value="{{ $product->slug }}">

        <br>

        <textarea name="description" class="form-control">{{ $product->description }}</textarea>

        <br>

        <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}">

        <br>

        <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">

        <br>

        @if ($product->image)
            <img src="{{ asset('uploads/products/' . $product->image) }}" width="100">
            <br><br>
        @endif

        <input type="file" name="image" class="form-control">

        <br>

        <button type="submit" class="btn btn-primary">
            Update Product
        </button>

    </form>
