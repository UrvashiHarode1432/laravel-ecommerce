@extends('frontend.layouts.app')
@section('content')
    <h2>Checkout</h2>

    <form action="{{ route('place.order') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-7">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control">
                    </textarea>
                </div>
            </div>

            <div class="col-md-5">
                <h4>Order Summery</h4>
                <table class="table table-bordered">
                    @php
                        $grandTotal = 0;
                    @endphp
                    @foreach (session('cart') as $id => $details)
                        @php
                            $total = $details['price'] * $details['quantity'];
                            $grandTotal += $total;
                        @endphp
                        <tr>
                            <td>{{ $details['name'] }}</td>
                            <td>
                                {{ $details['quantity'] }} X Rs.{{ $details['price'] }}
                            </td>
                            <td>
                                Rs.{{ $total }}
                            </td>
                        </tr>
                    @endforeach
                </table>

                <h5>
                    Grand Total: Rs.{{ $grandTotal }}
                </h5>

                <button type="submit" class="btn btn-success w-100">
                    Place Order
                </button>
            </div>
        </div>
    </form>
@endsection
