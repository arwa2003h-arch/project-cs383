<?php
// Fresh Laundry - SOAP client (Arwa)
// A plain PHP page that calls the SOAP service in order-service
// and shows the request and response XML.
// Open it with Laragon: http://localhost/fresh-laundry/soap-client/

// Address of the order-service. On demo day write the IP of the laptop
// that runs order-service (Mariah), for example: 'http://192.168.1.20:8001'
$orderServiceUrl = 'http://127.0.0.1:8001';
$soapUrl = $orderServiceUrl . '/api/soap';

// create the SOAP client (non-WSDL mode: we give the location and uri ourselves)
$client = new SoapClient(null, [
    'location' => $soapUrl,
    'uri'      => 'http://fresh-laundry/soap',
    'trace'    => true,   // keep the last request/response so we can show them
]);

$operation = $_GET['op'] ?? '';
$result    = null;
$error     = '';

try {
    if ($operation === 'getServices') {
        $result = $client->getServices();
    } elseif ($operation === 'getServicePrice') {
        $id = (int) ($_GET['id'] ?? 0);
        $result = $client->getServicePrice($id);
    }
} catch (SoapFault $fault) {
    // the server sent back a SOAP Fault
    $error = $fault->faultcode . ': ' . $fault->faultstring;
} catch (Exception $e) {
    $error = 'Could not reach the SOAP service. Is order-service running on port 8001?';
}

// make the XML readable (one tag per line)
function prettyXml($xml)
{
    if (!$xml) {
        return '';
    }
    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml);
    return $dom->saveXML();
}

$requestXml  = $operation ? prettyXml($client->__getLastRequest()) : '';
$responseXml = $operation ? prettyXml($client->__getLastResponse()) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fresh Laundry - SOAP Client</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h3 mb-1">Fresh Laundry - SOAP Client</h1>
    <p class="text-muted">Calls the SOAP service at <code><?= $soapUrl ?></code></p>

    <div class="row g-3 mb-4">
        <!-- Operation 1 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">getServices()</h2>
                    <p class="text-muted small">Returns all active laundry services and prices.</p>
                    <a href="?op=getServices" class="btn btn-primary">Call getServices</a>
                </div>
            </div>
        </div>

        <!-- Operation 2 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">getServicePrice(id)</h2>
                    <p class="text-muted small">Returns the price of one service. Try id 999 to see a SOAP Fault.</p>
                    <form method="GET" class="d-flex gap-2">
                        <input type="hidden" name="op" value="getServicePrice">
                        <label for="id" class="visually-hidden">Service id</label>
                        <input type="number" id="id" name="id" class="form-control" placeholder="Service id" required
                               value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
                        <button class="btn btn-primary">Call</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><strong>SOAP Fault</strong> - <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($operation === 'getServices' && $result): ?>
        <h2 class="h5">Result</h2>
        <table class="table table-bordered bg-white">
            <thead class="table-light">
                <tr><th>#</th><th>Name (EN)</th><th>Name (AR)</th><th>Price (SAR)</th></tr>
            </thead>
            <tbody>
                <?php foreach ($result as $service): ?>
                    <tr>
                        <td><?= $service['id'] ?></td>
                        <td><?= htmlspecialchars($service['name_en']) ?></td>
                        <td dir="rtl"><?= htmlspecialchars($service['name_ar']) ?></td>
                        <td><?= $service['unit_price'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($operation === 'getServicePrice' && $result): ?>
        <div class="alert alert-success" role="alert">
            <strong><?= htmlspecialchars($result['name_en']) ?></strong> costs
            <strong><?= $result['unit_price'] ?> SAR</strong> per item.
        </div>
    <?php endif; ?>

    <?php if ($operation): ?>
        <div class="row g-3">
            <div class="col-lg-6">
                <h2 class="h6">SOAP Request (sent)</h2>
                <pre class="bg-dark text-light p-3 rounded small" style="white-space: pre-wrap; word-break: break-all;"><?= htmlspecialchars($requestXml) ?></pre>
            </div>
            <div class="col-lg-6">
                <h2 class="h6">SOAP Response (received)</h2>
                <pre class="bg-dark text-light p-3 rounded small" style="white-space: pre-wrap; word-break: break-all;"><?= htmlspecialchars($responseXml) ?></pre>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
