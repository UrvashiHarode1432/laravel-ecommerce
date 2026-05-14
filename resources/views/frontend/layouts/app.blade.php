<!DOCTYPE html>
<html>

<head>
    <title>Ecommerce Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a href="/" class="navbar-brand">
                My Store
            </a>

            @php
                $cartCount = 0;

                foreach (session('cart', []) as $item) {
                    $cartCount += $item['quantity'];
                }
            @endphp

            <div class="d-flex">
                <a href="{{ route('my.orders') }}" class="btn btn-warning me-2">
                    My Orders
                </a>
                <a href="{{ route('cart') }}" class="btn btn-light">
                    Cart
                    <span class="badge bg-danger">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
            </div>

        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>

</html>
