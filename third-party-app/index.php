<?php
// Third-party app (Norah)
// small separate app (not part of website).
//use our system ONLY through REST API:
//1) POST /api/login (auth-service)   -> we get a token
//2) GET  /api/services (order-service)  -> sent with the token
//3) GET  /api/orders (order-service)  -> sent with the token

session_start();

//Addresses of the services. On demo day write the laptops' IP addresses here
//$authUrl  = 'http://<your-ip>:8000';
//$orderUrl = 'http://<mariah-ip>:8001';
$authUrl= 'http://127.0.0.1:8000';
$orderUrl= 'http://127.0.0.1:8001';
$ordersPath = '/api/orders';   // the "my orders" endpoint of the order-service

$message = '';
$messageType = 'danger';
$requests = [];   //every request we send, to show the JSON on the page

// Sends one request to an API with curl and gives back the status and the JSON
function callApi($method, $url, $data = null, $token = null)
{
    global $requests;

    $headers = ['Accept: application/json'];
    if ($data) {
        $headers[] = 'Content-Type: application/json';
    }
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);   // 0 = could not connect
    $error = curl_error($ch);

    $json = json_decode((string) $body, true);

    // keep it for the "requests" part of the page
    $requests[] = [
        'method' => $method,
        'url'    => $url,
        'status' => $status,
        'body'   => $json !== null ? json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : ($body ?: $error),
    ];

    return ['status' => $status, 'data' => $json];
}

// The list can be inside "data" (API resources) or be the answer itself
function getRows($json)
{
    if (isset($json['data']) && is_array($json['data'])) {
        return $json['data'];
    }
    return is_array($json) ? $json : [];
}

// short name for htmlspecialchars
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// ===== Logout =====
if (isset($_GET['logout'])) {
    if (isset($_SESSION['token'])) {
        callApi('POST', $authUrl . '/api/logout', null, $_SESSION['token']);
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

// ===== Login form was sent =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = callApi('POST', $authUrl . '/api/login', [
        'email'    => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? '',
    ]);

    if ($result['status'] == 200 && isset($result['data']['token'])) {
        $_SESSION['token'] = $result['data']['token'];   // the token is saved in the session
        $_SESSION['user'] = $result['data']['user'];
        $message = 'Login worked. We got a token from the auth-service.';
        $messageType = 'success';
    } elseif ($result['status'] == 401) {
        $message = 'Wrong email or password.';
    } elseif ($result['status'] == 403) {
        $message = 'This account is deactivated. Ask the admin.';
    } elseif ($result['status'] == 422) {
        $message = 'Please enter a valid email and password.';
    } elseif ($result['status'] == 429) {
        $message = 'Too many login tries. Wait one minute.';
    } elseif ($result['status'] == 0) {
        $message = 'Cannot reach the auth-service. Check its address and that it is running.';
    } else {
        $message = 'Something went wrong (status ' . $result['status'] . ').';
    }
}

// ===== Logged in: get the data with the token =====
$loggedIn = isset($_SESSION['token']);
$services = [];
$orders = [];

if ($loggedIn) {
    $token = $_SESSION['token'];

    $result = callApi('GET', $orderUrl . '/api/services', null, $token);
        if ($result['status'] == 200) {
        $services = getRows($result['data']);
    } elseif ($result['status'] == 401) {
        // token expired or not accepted: login again
        session_destroy();
        $loggedIn = false;
        $message = 'The token was not accepted. Please login again.';
    } elseif ($result['status'] == 0) {
        $message = 'Cannot reach the order-service. Check its address and that it is running.';
    } else {
        $message = 'Could not load the services (status ' . $result['status'] . ').';
    }
}

if ($loggedIn) {
    $result = callApi('GET', $orderUrl . $ordersPath . '?user_id=' . ($_SESSION['user']['id'] ?? ''), null, $token);    if ($result['status'] == 200) {
        $orders = getRows($result['data']);
    } elseif ($result['status'] != 0 && $message == '') {
        $message = 'Could not load the orders (status ' . $result['status'] . ').';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fresh Laundry - Third-Party App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Fresh Laundry - Third-Party App</span>
        <?php if ($loggedIn): ?>
            <span class="navbar-text me-3"><?= e($_SESSION['user']['name'] ?? '') ?> (<?= e($_SESSION['user']['role'] ?? '') ?>)</span>
            <a href="index.php?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<main class="container my-4">

    <p class="text-muted">
        This app is not part of the website. It uses only the REST API: login to get a token,
        then it sends the token to read the services and the orders.
    </p>

    <?php if ($message != ''): ?>
        <div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if (!$loggedIn): ?>

        <div class="card mx-auto" style="max-width: 420px;">
            <div class="card-header">Login</div>
            <div class="card-body">
                <form method="POST" action="index.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="customer@freshlaundry.test" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               value="Customer12345" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>

    <?php else: ?>

        <div class="card mb-4">
            <div class="card-header">Our token</div>
            <div class="card-body">
                <p class="mb-1">Logged in as <strong><?= e($_SESSION['user']['email'] ?? '') ?></strong></p>
                <p class="mb-0 text-break"><small>Token: <?= e(substr($_SESSION['token'], 0, 40)) ?>...</small></p>
            </div>
        </div>

        <h2 class="h4">Services <small class="text-muted">GET <?= e($orderUrl) ?>/api/services</small></h2>
        <div class="table-responsive mb-4">
            <table class="table table-striped bg-white">
                <thead>
                    <tr><th>#</th><th>Name (EN)</th><th>Name (AR)</th><th>Unit price</th><th>Active</th></tr>
                </thead>
                <tbody>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?= e($service['id'] ?? '') ?></td>
                        <td><?= e($service['name_en'] ?? '') ?></td>
                        <td><?= e($service['name_ar'] ?? '') ?></td>
                        <td><?= e($service['unit_price'] ?? '') ?></td>
                        <td><?= !empty($service['is_active']) ? 'Yes' : 'No' ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($services) == 0): ?>
                    <tr><td colspan="5" class="text-center text-muted">No services.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h2 class="h4">My orders <small class="text-muted">GET <?= e($orderUrl . $ordersPath) ?></small></h2>
        <div class="table-responsive mb-4">
            <table class="table table-striped bg-white">
                <thead>
                    <tr><th>#</th><th>Service</th><th>Items</th><th>Total</th><th>Status</th><th>Created</th></tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= e($order['id'] ?? '') ?></td>
                        <td><?= e($order['service_name'] ?? '') ?></td>
                        <td><?= e($order['item_count'] ?? '') ?></td>
                        <td><?= e($order['total_price'] ?? '') ?></td>
                        <td><?= e($order['status'] ?? '') ?></td>
                        <td><?= e($order['created_at'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($orders) == 0): ?>
                    <tr><td colspan="6" class="text-center text-muted">No orders.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <?php if (count($requests) > 0): ?>
        <h2 class="h4">Requests sent by this page (JSON)</h2>
        <?php foreach ($requests as $r): ?>
            <details class="mb-2 bg-white border rounded p-2">
                <summary><code><?= e($r['status']) ?> &nbsp; <?= e($r['method']) ?> &nbsp; <?= e($r['url']) ?></code></summary>
                <pre class="mt-2 mb-0"><?= e($r['body']) ?></pre>
            </details>
        <?php endforeach; ?>
    <?php endif; ?>

</main>

</body>
</html>