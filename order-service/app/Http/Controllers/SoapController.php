<?php

namespace App\Http\Controllers;

use App\Soap\LaundrySoap;
use Illuminate\Http\Request;
use SoapServer;

// SOAP endpoint: POST /api/soap
// It receives a SOAP XML envelope and answers with a SOAP XML envelope.
class SoapController extends Controller
{
    public function handle(Request $request)
    {
        // non-WSDL mode: we only need a uri (a name for our service)
        $server = new SoapServer(null, ['uri' => 'http://fresh-laundry/soap']);

        // the class that has the operations (getServices, getServicePrice)
        $server->setClass(LaundrySoap::class);

        // SoapServer prints the XML answer, so we catch it and return it
        ob_start();
        $server->handle($request->getContent());
        $xml = ob_get_clean();

        // a SOAP Fault is returned with HTTP 500
        $status = str_contains($xml, 'Fault>') ? 500 : 200;

        return response($xml, $status)->header('Content-Type', 'text/xml; charset=utf-8');
    }
}
