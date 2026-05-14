<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
            <h4>Admin Panel</h4>

            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a href="/admin/dashboard" class="nav-link text-white">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link text-white">Categories</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('products.index') }}" class="nav-link text-white">
                        Products
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders') }}" class="nav-link text-white">
                        Orders
                    </a>
                </li>
            </ul>
        </div>

        <div class="p-4 w-100">
            @yield('content')
        </div>
    </div>
</body>

</html>
