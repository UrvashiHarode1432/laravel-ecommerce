@extends('admin.layouts.app')
@section('content')
    <h2>Product List</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
        Add Product
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if ($product->image)
                        <img src="{{ asset('uploads/products/' . $product->image) }}" width="70">
                    @else
                        No Image
                    @endif
                </td>

                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->stock }}</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                        style="display: inline-block;">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('DElete this product?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
