@extends('frontend.layouts.app')
@section('content')
    <h2>Shopping Cart</h2>

    @if (session('cart'))
        <table class="table table-bordered">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            @php $grandTotal = 0; @endphp
            @foreach (session('cart') as $id => $details)
                @php
                    $total = $details['price'] * $details['quantity'];
                    $grandTotal += $total;
                @endphp

                <tr>
                    <td>
                        <img src="{{ asset('uploads/products/' . $details['image']) }}" width="70">
                    </td>
                    <td>{{ $details['name'] }}</td>
                    <td>Rs.{{ $details['price'] }}</td>
                    <td>
                        <form action="{{ route('update.cart') }}" method="POST" class="d-flex">
                            @csrf
                            <input type="hidden" name="id" value="{{ $id }}">
                            <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1"
                                class="form-control">
                            <button class="btn btn-primary btn-sm ms-2">Update</button>
                        </form>
                    </td>

                    <td>Rs.{{ $total }}</td>
                    <td>
                        <a href="{{ route('remove.cart', $id) }}" class="btn btn-danger btn-sm">Remove</a>
                    </td>
                </tr>
            @endforeach
        </table>

        <h4>Grand Total: Rs.{{ $grandTotal }}</h4>
        <a href="{{ route('checkout') }}" class="btn btn-success">
            Proceed To Checkout
        </a>
    @else
        <p>Cart is empty.</p>
    @endif
@endsection
