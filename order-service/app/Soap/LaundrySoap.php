<?php

namespace App\Soap;

use App\Models\Service;
use SoapFault;

// The SOAP operations that other systems can call.
// Each public function here = one SOAP operation.
class LaundrySoap
{
    // Operation 1: getServices
    // Returns all active laundry services with their prices.
    public function getServices()
    {
        $services = Service::where('is_active', true)->get();

        $list = [];
        foreach ($services as $service) {
            $list[] = [
                'id'         => $service->id,
                'name_en'    => $service->name_en,
                'name_ar'    => $service->name_ar,
                'unit_price' => (float) $service->unit_price,
            ];
        }

        return $list;
    }

    // Operation 2: getServicePrice
    // Returns the price of one service.
    // If the service does not exist, we send back a SOAP Fault (like 404 in REST).
    public function getServicePrice($id)
    {
        $service = Service::find($id);

        if (!$service || !$service->is_active) {
            // "Client" fault = the caller sent something wrong
            throw new SoapFault('Client', 'Service not found');
        }

        return [
            'id'         => $service->id,
            'name_en'    => $service->name_en,
            'unit_price' => (float) $service->unit_price,
        ];
    }
}
