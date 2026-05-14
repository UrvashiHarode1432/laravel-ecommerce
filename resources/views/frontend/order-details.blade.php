@extends('frontend.layouts.app')
@section('content')
    <h2>Order Details</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Customer Information</h5>
            <p>
                <strong>Name:</strong> {{ $order->name }}
            </p>
            <p>
                <strong>Email:</strong> {{ $order->email }}
            </p>
            <p>
                <strong>Phone:</strong> {{ $order->phone }}
            </p>
            <p>
                <strong>Address:</strong> {{ $order->address }}
            </p>
        </div>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>

        @foreach ($order->items as $item)
            <tr>
                <td>
                    {{ $item->product->name }}
                </td>
                <td>
                    {{ $item->price }}
                </td>
                <td>
                    {{ $item->quantity }}
                </td>
                <td>
                    {{ $item->total }}
                </td>
            </tr>
        @endforeach
    </table>

    <h4>
        Grand Total: Rs.{{ $order->grand_total }}
    </h4>
@endsection
