<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>My Orders - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css' rel='stylesheet'>
    <style>
        body { background: #f2f8fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar { background: #0e7c86; }
        .hero { background: linear-gradient(135deg, #0e7c86, #3cc3c9); color: white; border-radius: 16px; padding: 28px; }
        .stat-card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06); }
        .stat-icon { font-size: 30px; color: #0e7c86; }
        .table-card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06); overflow: hidden; }
        .table thead { background: #e6f4f5; }
    </style>
</head>
<body>
    @php
        $colors = ['Pending' => 'warning', 'In Progress' => 'info', 'Ready for Pickup' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
        $all = collect($orders);
    @endphp

    <nav class='navbar navbar-dark'>
        <div class='container'>
            <a class='navbar-brand fw-bold' href='/orders'><i class='bi bi-droplet-half'></i> Fresh Laundry</a>
            <a href='/orders/create' class='btn btn-light btn-sm'><i class='bi bi-plus-lg'></i> New Order</a>
        </div>
    </nav>

    <div class='container py-4'>
        <div class='hero mb-4'>
            <h2 class='mb-1'>My Orders</h2>
            <p class='mb-0'>Track your laundry orders and see their status</p>
        </div>

        @if(session('success'))
            <div class='alert alert-success'><i class='bi bi-check-circle'></i> {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class='alert alert-danger'><i class='bi bi-exclamation-circle'></i> {{ session('error') }}</div>
        @endif

        <div class='row g-3 mb-4'>
            <div class='col-md-4'>
                <div class='card stat-card'>
                    <div class='card-body d-flex align-items-center gap-3'>
                        <i class='bi bi-bag stat-icon'></i>
                        <div>
                            <div class='text-muted small'>Total Orders</div>
                            <h4 class='mb-0'>{{ $all->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class='col-md-4'>
                <div class='card stat-card'>
                    <div class='card-body d-flex align-items-center gap-3'>
                        <i class='bi bi-hourglass-split stat-icon'></i>
                        <div>
                            <div class='text-muted small'>Pending</div>
                            <h4 class='mb-0'>{{ $all->where('status', 'Pending')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class='col-md-4'>
                <div class='card stat-card'>
                    <div class='card-body d-flex align-items-center gap-3'>
                        <i class='bi bi-check2-circle stat-icon'></i>
                        <div>
                            <div class='text-muted small'>Completed</div>
                            <h4 class='mb-0'>{{ $all->where('status', 'Completed')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class='card table-card'>
            <div class='table-responsive'>
                <table class='table table-hover align-middle mb-0'>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class='fw-bold'>#{{ $order['id'] }}</td>
                                <td>{{ $order['service_name'] }}</td>
                                <td>{{ $order['item_count'] }}</td>
                                <td>{{ $order['total_price'] }} SAR</td>
                                <td><span class='badge rounded-pill text-bg-{{ $colors[$order['status']] ?? 'secondary' }}'>{{ $order['status'] }}</span></td>
                                <td>
                                    @if($order['status'] == 'Pending')
                                        <div class='d-flex gap-2'>
                                            <a href='/orders/{{ $order['id'] }}/edit' class='btn btn-sm btn-outline-primary'><i class='bi bi-pencil'></i> Edit</a>
                                            <form method='POST' action='/orders/{{ $order['id'] }}/cancel'>
                                                @csrf
                                                @method('PATCH')
                                                <button type='submit' class='btn btn-sm btn-outline-danger'><i class='bi bi-x-circle'></i> Cancel</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan='6' class='text-center py-5 text-muted'>
                                    <i class='bi bi-inbox fs-1 d-block'></i>
                                    No orders yet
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