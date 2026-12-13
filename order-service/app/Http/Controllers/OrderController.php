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
    // عرض طلبات المستخدم الحالي (أو حسب user_id)
    public function index(Request $request)
    {
        $query = Order::latest();

        $userId = $request->user()->id ?? $request->input('user_id');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return OrderResource::collection($query->get());
    }

    // عرض كل الطلبات للأدمن والموظفين
    public function all(Request $request)
    {
        $query = Order::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return OrderResource::collection($query->get());
    }

    // إنشاء طلب جديد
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

        $user = $request->user();

        $order = Order::create([
            'user_id'        => $user->id ?? $request->user_id,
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

    // عرض تفاصيل طلب واحد
    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(new OrderResource($order));
    }

    // تحديث حالة الطلب وإرسال إشعار لأروى
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Pending,Processing,Completed,Cancelled',
        ]);

        $order = Order::find($id);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->update(['status' => $request->status]);
        $this->notify($order, $request->bearerToken());

        return response()->json(new OrderResource($order));
    }

    // إلغاء الطلب
    public function cancel(Request $request, $id)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status === 'Completed') {
            return response()->json(['message' => 'Completed orders cannot be cancelled'], 422);
        }

        $order->update(['status' => 'Cancelled']);
        $this->notify($order, $request->bearerToken());

        return response()->json(new OrderResource($order));
    }

    // إحصائيات الطلبات لداشبورد ليان
    public function stats()
    {
        return response()->json([
            'total_orders'      => Order::count(),
            'pending_orders'    => Order::where('status', 'Pending')->count(),
            'processing_orders' => Order::where('status', 'Processing')->count(),
            'completed_orders'  => Order::where('status', 'Completed')->count(),
            'cancelled_orders'  => Order::where('status', 'Cancelled')->count(),
            'total_revenue'     => (float) Order::where('status', '!=', 'Cancelled')->sum('total_price'),
        ]);
    }

    // إرسال إشعار لخدمة الإشعارات (أروى)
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