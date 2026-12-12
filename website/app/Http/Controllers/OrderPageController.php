<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderPageController extends Controller
{
    public function index()
    {
        $queryParams = [];
        if (session()->has('user_id')) {
            $queryParams['user_id'] = session('user_id');
        }

        $response = Http::withToken(session('token'))
            ->get(config('services.order.url') . '/api/orders', $queryParams);

        $orders = $response->successful() ? ($response->json('data') ?? []) : [];

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $response = Http::withToken(session('token'))
            ->get(config('services.order.url') . '/api/services');

        $services = $response->successful() ? ($response->json('data') ?? []) : [];

        return view('orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $response = Http::withToken(session('token'))
            ->post(config('services.order.url') . '/api/orders', [
                'user_id'        => session('user_id'),
                'customer_name'  => $request->customer_name ?? session('user_name'),
                'customer_email' => $request->customer_email ?? session('user_email'),
                'service_id'     => $request->service_id,
                'item_count'     => $request->item_count,
            ]);

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order created successfully');
        }

        return back()->with('error', $response->json('message') ?? 'Could not create the order');
    }
}