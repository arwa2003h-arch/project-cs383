<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    // Admin dashboard: gets the numbers from dashboard-service (port 8003)
    public function index()
    {
        // if the service does not answer, the page shows N/A
        $data = [
            'total_orders'    => 'N/A',
            'total_customers' => 'N/A',
            'total_revenue'   => 'N/A',
            'by_status'       => [],
        ];

        try {
            $response = Http::withToken(session('token'))->acceptJson()
                ->get(config('services.dashboard.url') . '/api/dashboard');

            if ($response->successful()) {
                $data = $response->json();
            }
        } catch (\Exception $e) {
            session()->now('error', __('dashboard.service_down'));
        }

        return view('dashboard', [
            'totalOrders'    => $data['total_orders'],
            'totalCustomers' => $data['total_customers'],
            'totalRevenue'   => $data['total_revenue'],
            'byStatus'       => $data['by_status'],
        ]);
    }
}