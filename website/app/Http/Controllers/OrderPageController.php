<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderPageController extends Controller
{
    private function api()
    {
        return Http::withToken(session('token'))->acceptJson();
    }

    private function url($path)
    {
        return config('services.order.url') . $path;
    }

    private function isStaff()
    {
        return in_array(session('role'), ['admin', 'staff']);
    }

    public function index(Request $request)
    {
        if ($this->isStaff()) {
            $response = $this->api()->get($this->url('/api/orders/all'), ['status' => $request->status]);
            $orders = $response->successful() ? ($response->json('data') ?? []) : [];

            return view('orders.manage', compact('orders'));
        }

        $response = $this->api()->get($this->url('/api/orders'));
        $orders = $response->successful() ? ($response->json('data') ?? []) : [];

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $response = $this->api()->get($this->url('/api/services'));
        $services = $response->successful() ? ($response->json('data') ?? []) : [];

        return view('orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $response = $this->api()->post($this->url('/api/orders'), [
            'service_id' => $request->service_id,
            'item_count' => $request->item_count,
        ]);

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order created successfully');
        }

        return back()->with('error', $response->json('message') ?? 'Could not create the order');
    }

    public function edit($id)
    {
        $orderResponse = $this->api()->get($this->url('/api/orders/' . $id));

        if (!$orderResponse->successful()) {
            return redirect('/orders')->with('error', 'Order not found');
        }

        $servicesResponse = $this->api()->get($this->url('/api/services'));
        $services = $servicesResponse->successful() ? ($servicesResponse->json('data') ?? []) : [];
        $order = $orderResponse->json();

        return view('orders.edit', compact('order', 'services'));
    }

    public function update(Request $request, $id)
    {
        $response = $this->api()->put($this->url('/api/orders/' . $id), [
            'service_id' => $request->service_id,
            'item_count' => $request->item_count,
        ]);

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order updated successfully');
        }

        return redirect('/orders')->with('error', $response->json('message') ?? 'Could not update the order');
    }

    public function cancel($id)
    {
        $response = $this->api()->patch($this->url('/api/orders/' . $id . '/cancel'));

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order cancelled');
        }

        return redirect('/orders')->with('error', $response->json('message') ?? 'Could not cancel the order');
    }

    public function updateStatus(Request $request, $id)
    {
        $response = $this->api()->patch($this->url('/api/orders/' . $id . '/status'), [
            'status' => $request->status,
        ]);

        if ($response->successful()) {
            return redirect('/orders')->with('success', 'Order status updated');
        }

        return redirect('/orders')->with('error', $response->json('message') ?? 'Could not update the status');
    }
}