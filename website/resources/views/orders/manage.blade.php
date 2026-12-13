<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Manage Orders - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css' rel='stylesheet'>
    <style>
        body { background: #f2f8fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar { background: #0e7c86; }
        .hero { background: linear-gradient(135deg, #0e7c86, #3cc3c9); color: white; border-radius: 16px; padding: 28px; }
        .table-card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06); overflow: hidden; }
        .table thead { background: #e6f4f5; }
        .btn-main { background: #0e7c86; color: white; border: none; }
        .btn-main:hover { background: #0a626a; color: white; }
    </style>
</head>
<body>
    @php
        $statuses = ['Pending', 'In Progress', 'Ready for Pickup', 'Completed', 'Cancelled'];
        $colors = ['Pending' => 'warning', 'In Progress' => 'info', 'Ready for Pickup' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
    @endphp

    <nav class='navbar navbar-dark'>
        <div class='container'>
            <a class='navbar-brand fw-bold' href='/orders'><i class='bi bi-droplet-half'></i> Fresh Laundry</a>
        </div>
    </nav>

    <div class='container py-4'>
        <div class='hero mb-4'>
            <h2 class='mb-1'>Manage Orders</h2>
            <p class='mb-0'>See all customer orders and update their status</p>
        </div>

        @if(session('success'))
            <div class='alert alert-success'><i class='bi bi-check-circle'></i> {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class='alert alert-danger'><i class='bi bi-exclamation-circle'></i> {{ session('error') }}</div>
        @endif

        <form method='GET' action='/orders' class='d-flex gap-2 mb-3'>
            <select name='status' class='form-select' style='max-width: 240px;'>
                <option value=''>All statuses</option>
                @foreach($statuses as $s)
                    <option value='{{ $s }}' @selected(request('status') == $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type='submit' class='btn btn-main'><i class='bi bi-funnel'></i> Filter</button>
        </form>

        <div class='card table-card'>
            <div class='table-responsive'>
                <table class='table table-hover align-middle mb-0'>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Change Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class='fw-bold'>#{{ $order['id'] }}</td>
                                <td>{{ $order['customer_name'] ?? '-' }}</td>
                                <td>{{ $order['service_name'] }}</td>
                                <td>{{ $order['item_count'] }}</td>
                                <td>{{ $order['total_price'] }} SAR</td>
                                <td><span class='badge rounded-pill text-bg-{{ $colors[$order['status']] ?? 'secondary' }}'>{{ $order['status'] }}</span></td>
                                <td>
                                    <form method='POST' action='/orders/{{ $order['id'] }}/status' class='d-flex gap-2'>
                                        @csrf
                                        @method('PATCH')
                                        <select name='status' class='form-select form-select-sm'>
                                            @foreach($statuses as $s)
                                                <option value='{{ $s }}' @selected($order['status'] == $s)>{{ $s }}</option>
                                            @endforeach
                                        </select>
                                        <button type='submit' class='btn btn-sm btn-main'>Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan='7' class='text-center py-5 text-muted'>
                                    <i class='bi bi-inbox fs-1 d-block'></i>
                                    No orders found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>