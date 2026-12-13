<?php

namespace App\Mcp\Resources;

use Illuminate\Support\Facades\Http;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Resource;

#[Description('Fresh Laundry services and their prices (read only).')]
class ServicesResource extends Resource
{
    public function handle(Request $request): Response
    {
       
        $token = request()->bearerToken();

        try {
            
            $response = Http::withToken($token)->acceptJson()
                ->get(config('services.order.url') . '/api/services');

            if ($response->successful()) {
                return Response::json($response->json('data'));
            }

            return Response::error('Please log in first to see the services.');
        } catch (\Exception $e) {
            return Response::error('The order service is not available right now.');
        }
    }
}