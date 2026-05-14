@extends('frontend.layouts.app')
@section('content')
    <h2>My Orders</h2>

    <table class="table table-bordered">
        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        @foreach ($order as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>Rs.{{ $order->grand_total }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $order->order_status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('order.details', $order->id) }}" class="btn btn-dark btn-sm">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
