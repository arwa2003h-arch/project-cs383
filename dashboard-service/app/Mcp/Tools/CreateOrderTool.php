<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Http;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new laundry order for the logged in customer.')]
class CreateOrderTool extends Tool
{
    public function handle(Request $request): Response
    {
        $request->validate([
            'service_id' => 'required|integer',
            'item_count' => 'required|integer|min:1|max:100',
        ]);

        $token = request()->bearerToken();

        try {
            // get the user from auth-service
            $me = Http::withToken($token)->acceptJson()
                ->get(config('services.auth.url') . '/api/me');

            if (! $me->successful()) {
                return Response::error('Please log in first.');
            }

            $user = $me->json('data');

            // only customers can make orders
            if ($user['role'] !== 'customer') {
                return Response::error('Only customers can create orders.');
            }

            // send the order to order-service
            $order = Http::withToken($token)->acceptJson()
                ->post(config('services.order.url') . '/api/orders', [
                    'user_id'        => $user['id'],
                    'customer_name'  => $user['name'],
                    'customer_email' => $user['email'],
                    'service_id'     => $request->get('service_id'),
                    'item_count'     => $request->get('item_count'),
                ]);

            if ($order->successful()) {
                return Response::json($order->json());
            }

            return Response::error($order->json('message') ?? 'Could not create the order.');
        } catch (\Exception $e) {
            return Response::error('A service is not available right now.');
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'service_id' => $schema->integer()->description('The id of the laundry service.')->required(),
            'item_count' => $schema->integer()->description('How many items (1 to 100).')->required(),
        ];
    }
}