@extends('frontend.layouts.app')

@section('content')
    <div class="row">

        <div class="col-md-5">

            @if ($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}" class="img-fluid">
            @endif

        </div>

        <div class="col-md-7">

            <h2>{{ $product->name }}</h2>

            <h4 class="text-success">
                ₹{{ $product->price }}
            </h4>

            <p>
                {{ $product->description }}
            </p>

            <p>
                Stock: {{ $product->stock }}
            </p>

            <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                @csrf

                @php
                    $cart = session('cart', []);
                @endphp

                <div class="d-flex gap-2">

                    <form action="{{ route('add.to.cart', $product->id) }}" method="POST">

                        @csrf

                        <button class="btn btn-primary">
                            Add To Cart
                        </button>

                    </form>

                    @if (isset($cart[$product->id]))
                        <a href="{{ route('cart') }}" class="btn btn-success">

                            Go To Cart

                        </a>
                    @endif

                </div>

            </form>

        </div>

    </div>
@endsection
