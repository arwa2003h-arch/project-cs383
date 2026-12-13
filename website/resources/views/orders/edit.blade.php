<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Edit Order - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css' rel='stylesheet'>
    <style>
        body { background: #f2f8fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar { background: #0e7c86; }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 2px 14px rgba(0, 0, 0, 0.08); }
        .form-title { color: #0e7c86; }
        .btn-main { background: #0e7c86; color: white; border: none; }
        .btn-main:hover { background: #0a626a; color: white; }
    </style>
</head>
<body>
    <nav class='navbar navbar-dark'>
        <div class='container'>
            <a class='navbar-brand fw-bold' href='/orders'><i class='bi bi-droplet-half'></i> Fresh Laundry</a>
            <a href='/orders' class='btn btn-light btn-sm'><i class='bi bi-list-ul'></i> My Orders</a>
        </div>
    </nav>

    <div class='container py-4' style='max-width: 560px;'>
        <div class='card form-card'>
            <div class='card-body p-4'>
                <h3 class='form-title mb-4'>Edit Order #{{ $order['id'] }}</h3>

                <form method='POST' action='/orders/{{ $order['id'] }}'>
                    @csrf
                    @method('PUT')
                    <div class='mb-3'>
                        <label class='form-label'>Service</label>
                        <select name='service_id' class='form-select' required>
                            @foreach($services as $service)
                                <option value='{{ $service['id'] }}' @selected($service['id'] == $order['service_id'])>{{ $service['name_en'] }} - {{ $service['unit_price'] }} SAR</option>
                            @endforeach
                        </select>
                    </div>
                    <div class='mb-4'>
                        <label class='form-label'>Number of items</label>
                        <input type='number' name='item_count' class='form-control' min='1' max='100' value='{{ $order['item_count'] }}' required>
                    </div>
                    <div class='d-flex gap-2'>
                        <button type='submit' class='btn btn-main flex-fill'><i class='bi bi-check-lg'></i> Save Changes</button>
                        <a href='/orders' class='btn btn-outline-secondary'>Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>