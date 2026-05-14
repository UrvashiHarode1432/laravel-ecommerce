@extends('admin.layouts.app')
@section('content')
    <h2>All Orders</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Order ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        @foreach ($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>#{{ $order->user->name }}</td>
                <td>#{{ $order->grand_total }}</td>
                <td>#{{ $order->order_status }}</td>
                <td>#{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-dark btn-sm">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
