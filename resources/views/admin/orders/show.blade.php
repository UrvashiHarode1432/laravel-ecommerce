@extends('admin.layouts.app')
@section('content')
    <h2>Order Details #{{ $order->id }}</h2>

    @if (session('successs'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Email:</strong> {{ $order->email }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p><strong>Total:</strong> {{ $order->grand_total }}</p>
        </div>
    </div>

    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="mb-4">
        @csrf

        <label>Order Status</label>
        <select name="order_status" class="form-control mb-2">
            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>
                Pending
            </option>
            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>
                Processing
            </option>
            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>
                Shipped
            </option>
            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>
                Delivered
            </option>
            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>
                Cancelled
            </option>
        </select>

        <button class="btn btn-primary">
            Update Status
        </button>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->total }}</td>
            </tr>
        @endforeach
    </table>
@endsection
