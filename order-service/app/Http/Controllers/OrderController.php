<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Orders API (Mariah)
class OrderController extends Controller
{
    // customer: her orders
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->latest()->get();

        return OrderResource::collection($orders);
    }

    // customer: one of her orders
    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)->find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return new OrderResource($order);
    }

    // customer: new order
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|integer',
            'item_count' => 'required|integer|min:1|max:100',
        ]);

        $service = Service::where('is_active', true)->find($request->service_id);

        if (!$service) {
            return response()->json(['message' => 'Service is not available'], 422);
        }

        $order = Order::create([
            'user_id'        => $request->user()->id,
            'customer_name'  => $request->user()->name,
            'customer_email' => $request->user()->email,
            'service_id'     => $service->id,
            'service_name'   => $service->name_en,
            'unit_price'     => $service->unit_price,
            'item_count'     => $request->item_count,
            'total_price'    => $service->unit_price * $request->item_count,
            'status'         => 'Pending',
        ]);

        return response()->json(new OrderResource($order), 201);
    }

    // customer: edit her order (only while Pending)
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_id' => 'required|integer',
            'item_count' => 'required|integer|min:1|max:100',
        ]);

        $order = Order::where('user_id', $request->user()->id)->find($id);

        if (!$order || $order->status != 'Pending') {
            return response()->json(['message' => 'Only pending orders can be edited'], 422);
        }

        $service = Service::where('is_active', true)->find($request->service_id);

        if (!$service) {
            return response()->json(['message' => 'Service is not available'], 422);
        }

        $order->update([
            'service_id'   => $service->id,
            'service_name' => $service->name_en,
            'unit_price'   => $service->unit_price,
            'item_count'   => $request->item_count,
            'total_price'  => $service->unit_price * $request->item_count,
        ]);

        return new OrderResource($order);
    }

    // customer: cancel her order (only while Pending)
    public function cancel(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)->find($id);

        if (!$order || $order->status != 'Pending') {
            return response()->json(['message' => 'Only pending orders can be cancelled'], 422);
        }

        $order->update(['status' => 'Cancelled']);

        return new OrderResource($order);
    }

    // admin + staff: all orders (optional filter ?status=Pending)
    public function all(Request $request)
    {
        $orders = Order::latest();

        if ($request->status) {
            $orders->where('status', $request->status);
        }

        return OrderResource::collection($orders->get());
    }

    // admin + staff: change the status (and the number of items if needed)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:Pending,In Progress,Ready for Pickup,Completed,Cancelled',
            'item_count' => 'nullable|integer|min:1|max:100',
        ]);

        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($request->item_count) {
            $order->item_count  = $request->item_count;
            $order->total_price = $order->unit_price * $request->item_count;
        }

        $order->status = $request->status;
        $order->save();

        $this->notify($order, $request->bearerToken());

        return new OrderResource($order);
    }

    // admin + staff: numbers for Layan's dashboard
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

    // send a notification to Arwa's notification-service (port 8002)
    private function notify($order, $token)
    {
        try {
            Http::withToken($token)->connectTimeout(2)->timeout(3)
                ->post(config('services.notification.url') . '/api/notifications', [
                    'user_id'  => $order->user_id,
                    'order_id' => $order->id,
                    'status'   => $order->status,
                ]);
        } catch (\Exception $e) {
            // notification-service is off: the order is still saved
        }
    }
}
