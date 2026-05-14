@extends('frontend.layouts.app')

@section('content')
    <h2 class="mb-4">Latest Products</h2>

    <div class="row">

        @foreach ($products as $product)
            <div class="col-md-3 mb-4">

                <div class="card h-100">

                    @if ($product->image)
                        <img src="{{ asset('uploads/products/' . $product->image) }}" class="card-img-top" height="220"
                            style="object-fit:cover;">
                    @endif

                    <div class="card-body">

                        <h5>{{ $product->name }}</h5>

                        <p class="text-success">
                            ₹{{ $product->price }}
                        </p>

                        <a href="{{ route('product.detail', $product->slug) }}" class="btn btn-dark btn-sm">
                            View Details
                        </a>

                        <form action="{{ route('add.to.cart', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Add To Cart</button>
                        </form>

                    </div>

                </div>

            </div>
        @endforeach

    </div>
@endsection
