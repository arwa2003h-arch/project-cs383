<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->latest()->get();

        return OrderResource::collection($orders);
    }

    public function all(Request $request)
    {
        $query = Order::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return OrderResource::collection($query->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|integer',
            'item_count' => 'required|integer|min:1|max:100',
        ]);

        $service = Service::find($request->service_id);

        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        if (!$service->is_active) {
            return response()->json(['message' => 'Service is not available'], 422);
        }

        $user = $request->user();

        $order = Order::create([
            'user_id'        => $user->id,
            'customer_name'  => $user->name ?? $request->customer_name,
            'customer_email' => $user->email ?? $request->customer_email,
            'service_id'     => $service->id,
            'service_name'   => $service->name_en,
            'unit_price'     => $service->unit_price,
            'item_count'     => $request->item_count,
            'total_price'    => $service->unit_price * $request->item_count,
            'status'         => 'Pending',
        ]);

        $this->notify($order, $request->bearerToken());

        return response()->json(new OrderResource($order), 201);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('id', $id)->where('user_id', $request->user()->id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(new OrderResource($order));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|integer',
            'item_count' => 'required|integer|min:1|max:100',
        ]);

        $order = Order::where('id', $id)->where('user_id', $request->user()->id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status !== 'Pending') {
            return response()->json(['message' => 'Only pending orders can be edited'], 422);
        }

        $service = Service::find($request->service_id);

        if (!$service || !$service->is_active) {
            return response()->json(['message' => 'Service is not available'], 422);
        }

        $order->update([
            'service_id'   => $service->id,
            'service_name' => $service->name_en,
            'unit_price'   => $service->unit_price,
            'item_count'   => $request->item_count,
            'total_price'  => $service->unit_price * $request->item_count,
        ]);

        return response()->json(new OrderResource($order));
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::where('id', $id)->where('user_id', $request->user()->id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status !== 'Pending') {
            return response()->json(['message' => 'Only pending orders can be cancelled'], 422);
        }

        $order->update(['status' => 'Cancelled']);
        $this->notify($order, $request->bearerToken());

        return response()->json(new OrderResource($order));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Pending,In Progress,Ready for Pickup,Completed,Cancelled',
        ]);

        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->update(['status' => $request->status]);
        $this->notify($order, $request->bearerToken());

        return response()->json(new OrderResource($order));
    }

    public function stats()
    {
        return response()->json([
            'total_orders'            => Order::count(),
            'pending_orders'          => Order::where('status', 'Pending')->count(),
            'in_progress_orders'      => Order::where('status', 'In Progress')->count(),
            'ready_for_pickup_orders' => Order::where('status', 'Ready for Pickup')->count(),
            'completed_orders'        => Order::where('status', 'Completed')->count(),
            'cancelled_orders'        => Order::where('status', 'Cancelled')->count(),
            'total_revenue'           => (float) Order::where('status', '!=', 'Cancelled')->sum('total_price'),
        ]);
    }

    protected function notify(Order $order, ?string $token = null): void
    {
        $url = rtrim(env('NOTIFICATION_SERVICE_URL', 'http://127.0.0.1:8002'), '/') . '/api/notifications';

        try {
            Http::timeout(5)
                ->withToken((string) $token)
                ->post($url, [
                    'user_id'  => $order->user_id,
                    'order_id' => $order->id,
                    'status'   => $order->status,
                    'message'  => "Order #{$order->id} status is now {$order->status}",
                ]);
        } catch (\Throwable $e) {
            Log::warning('Notification failed: ' . $e->getMessage());
        }
    }
}