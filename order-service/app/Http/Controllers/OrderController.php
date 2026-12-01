<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // My orders: customer sees only her own orders
    public function index(Request $request)
    {
        // TODO: take user id from the JWT token (Norah) instead of ?user_id=
        $userId = $request->user_id;

        if (!$userId) {
            return response()->json(['message' => 'user_id is required'], 422);
        }

        $orders = Order::where('user_id', $userId)->latest()->get();

        return OrderResource::collection($orders);
    }

    // Create a new order
    public function store(Request $request)
    {
        // TODO: user_id, customer_name, customer_email will come from the JWT (Norah)
        $request->validate([
            'user_id'        => 'required|integer',
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'required|email',
            'service_id'     => 'required|integer',
            'item_count'     => 'required|integer|min:1|max:100',
        ]);

        $service = Service::find($request->service_id);

        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        // inactive services are hidden from new orders
        if (!$service->is_active) {
            return response()->json(['message' => 'Service is not available'], 422);
        }

        $order = Order::create([
            'user_id'        => $request->user_id,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'service_id'     => $service->id,
            'service_name'   => $service->name_en,
            'unit_price'     => $service->unit_price,
            'item_count'     => $request->item_count,
            'total_price'    => $service->unit_price * $request->item_count,
            'status'         => 'Pending',
        ]);

        $order->refresh();

        return response()->json(new OrderResource($order), 201);
    }
}