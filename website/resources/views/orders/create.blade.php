<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>New Order - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css' rel='stylesheet'>
    <style>
        body { background: #f2f8fa; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar { background: #0e7c86; }
        .form-card { border: none; border-radius: 16px; box-shadow: 0 2px 14px rgba(0, 0, 0, 0.08); }
        .form-title { color: #0e7c86; }
        .btn-main { background: #0e7c86; color: white; border: none; }
        .btn-main:hover { background: #0a626a; color: white; }
        .total-box { background: #e6f4f5; border-radius: 12px; padding: 14px; }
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
                <h3 class='form-title mb-1'>New Order</h3>
                <p class='text-muted mb-4'>Choose your service and we will take care of the rest</p>

                @if(session('error'))
                    <div class='alert alert-danger'><i class='bi bi-exclamation-circle'></i> {{ session('error') }}</div>
                @endif

                <form method='POST' action='/orders'>
                    @csrf
                    <div class='mb-3'>
                        <label class='form-label'>Name</label>
                        <div class='input-group'>
                            <span class='input-group-text'><i class='bi bi-person'></i></span>
                            <input type='text' name='customer_name' class='form-control' required>
                        </div>
                    </div>
                    <div class='mb-3'>
                        <label class='form-label'>Email</label>
                        <div class='input-group'>
                            <span class='input-group-text'><i class='bi bi-envelope'></i></span>
                            <input type='email' name='customer_email' class='form-control' required>
                        </div>
                    </div>
                    <div class='mb-3'>
                        <label class='form-label'>Service</label>
                        <div class='input-group'>
                            <span class='input-group-text'><i class='bi bi-basket'></i></span>
                            <select name='service_id' id='service' class='form-select' required>
                                @foreach($services as $service)
                                    <option value='{{ $service['id'] }}' data-price='{{ $service['unit_price'] }}'>{{ $service['name_en'] }} - {{ $service['unit_price'] }} SAR</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class='mb-3'>
                        <label class='form-label'>Number of items</label>
                        <div class='input-group'>
                            <span class='input-group-text'><i class='bi bi-123'></i></span>
                            <input type='number' name='item_count' id='count' class='form-control' min='1' max='100' value='1' required>
                        </div>
                    </div>

                    <div class='total-box d-flex justify-content-between mb-4'>
                        <span>Total</span>
                        <strong><span id='total'>0.00</span> SAR</strong>
                    </div>

                    <div class='d-flex gap-2'>
                        <button type='submit' class='btn btn-main flex-fill'><i class='bi bi-check-lg'></i> Save Order</button>
                        <a href='/orders' class='btn btn-outline-secondary'>Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const service = document.getElementById('service');
        const count = document.getElementById('count');
        const total = document.getElementById('total');

        function updateTotal() {
            const option = service.options[service.selectedIndex];
            const price = option ? option.dataset.price : 0;
            total.textContent = (price * count.value).toFixed(2);
        }

        service.addEventListener('change', updateTotal);
        count.addEventListener('input', updateTotal);
        updateTotal();
    </script>
</body>
</html>