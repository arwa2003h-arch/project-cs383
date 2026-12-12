<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>My Orders - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
    <div class='container mt-5'>
        <div class='d-flex justify-content-between align-items-center mb-3'>
            <h2>My Orders</h2>
            <a href='/orders/create' class='btn btn-primary'>New Order</a>
        </div>

        @if(session('success'))
            <div class='alert alert-success'>{{ session('success') }}</div>
        @endif

        <table class='table table-bordered'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order['id'] }}</td>
                        <td>{{ $order['service_name'] }}</td>
                        <td>{{ $order['item_count'] }}</td>
                        <td>{{ $order['total_price'] }} SAR</td>
                        <td><span class='badge bg-info'>{{ $order['status'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan='5' class='text-center'>No orders yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>