<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>New Order - Fresh Laundry</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
    <div class='container mt-5' style='max-width: 500px;'>
        <h2 class='mb-3'>New Order</h2>

        @if(session('error'))
            <div class='alert alert-danger'>{{ session('error') }}</div>
        @endif

        <form method='POST' action='/orders'>
            @csrf
            <div class='mb-3'>
                <label class='form-label'>Name</label>
                <input type='text' name='customer_name' class='form-control' required>
            </div>
            <div class='mb-3'>
                <label class='form-label'>Email</label>
                <input type='email' name='customer_email' class='form-control' required>
            </div>
            <div class='mb-3'>
                <label class='form-label'>Service</label>
                <select name='service_id' class='form-select' required>
                    @foreach($services as $service)
                        <option value='{{ $service['id'] }}'>{{ $service['name_en'] }} - {{ $service['unit_price'] }} SAR</option>
                    @endforeach
                </select>
            </div>
            <div class='mb-3'>
                <label class='form-label'>Number of items</label>
                <input type='number' name='item_count' class='form-control' min='1' max='100' required>
            </div>
            <button type='submit' class='btn btn-primary'>Save Order</button>
            <a href='/orders' class='btn btn-secondary'>Back</a>
        </form>
    </div>
</body>
</html>