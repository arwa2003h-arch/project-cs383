<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    // My orders: filters by user_id if provided, otherwise returns all orders
    public function index(Request $request)
    {
        $query = Order::latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        return OrderResource::collection($query->get());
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

        if (method_exists($this, 'notify')) {
            $this->notify($order, $request->bearerToken());
        }

        return response()->json(new OrderResource($order), 201);
    }
}