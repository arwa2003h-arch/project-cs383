<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    // GET /api/dashboard : summary numbers for the admin dashboard
    public function index(Request $request)
    {
        $token = $request->bearerToken();

        // 1) customers count from auth-service (Norah)
        $totalCustomers = 'N/A';

        try {
            $response = Http::withToken($token)->acceptJson()
                ->get(config('services.auth.url') . '/api/users');

            if ($response->successful()) {
                $totalCustomers = 0;
                foreach ($response->json('data') as $user) {
                    if ($user['role'] === 'customer') {
                        $totalCustomers++;
                    }
                }
            }
        } catch (\Exception $e) {
            // auth-service is down: keep N/A
        }

        // 2) orders numbers from order-service (Mariah)
        $totalOrders = 'N/A';
        $totalRevenue = 'N/A';
        $byStatus = [];

        try {
            $response = Http::withToken($token)->acceptJson()
                ->get(config('services.order.url') . '/api/orders/stats');

            if ($response->successful()) {
                $stats = $response->json();

                $totalOrders = $stats['total_orders'];
                $totalRevenue = $stats['total_revenue'];
                $byStatus = [
                    'Pending'          => $stats['pending_orders'],
                    'In Progress'      => $stats['in_progress_orders'],
                    'Ready for Pickup' => $stats['ready_for_pickup_orders'],
                    'Completed'        => $stats['completed_orders'],
                    'Cancelled'        => $stats['cancelled_orders'],
                ];
            }
        } catch (\Exception $e) {
            // order-service is down: keep N/A
        }

        return response()->json([
            'total_orders'    => $totalOrders,
            'total_customers' => $totalCustomers,
            'total_revenue'   => $totalRevenue,
            'by_status'       => $byStatus,
        ], 200);
    }
}