<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Orders pages (Mariah). All data comes from order-service (port 8001).
class OrderPageController extends Controller
{
    // send the request with the user's token (saved in the session at login)
    private function api()
    {
        return Http::withToken(session('token'))->acceptJson()
            ->baseUrl(config('services.order.url') . '/api');
    }

    // customer: my orders  |  admin/staff: manage all orders
    public function index(Request $request)
    {
        if (in_array(session('role'), ['admin', 'staff'])) {
            $orders = $this->api()->get('/orders/all', ['status' => $request->status])->json('data') ?? [];

            return view('orders.manage', compact('orders'));
        }

        $orders = $this->api()->get('/orders')->json('data') ?? [];

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $services = $this->api()->get('/services')->json('data') ?? [];

        return view('orders.create', compact('services'));
    }

    public function store(Request $request)
    {
        $response = $this->api()->post('/orders', $request->only('service_id', 'item_count'));

        return $this->back($response, 'orders.created');
    }

    public function edit($id)
    {
        $order = $this->api()->get('/orders/' . $id)->json('data');
        $services = $this->api()->get('/services')->json('data') ?? [];

        if (!$order) {
            return redirect('/orders')->with('error', __('orders.not_found'));
        }

        return view('orders.edit', compact('order', 'services'));
    }

    public function update(Request $request, $id)
    {
        $response = $this->api()->put('/orders/' . $id, $request->only('service_id', 'item_count'));

        return $this->back($response, 'orders.updated');
    }

    public function cancel($id)
    {
        $response = $this->api()->patch('/orders/' . $id . '/cancel');

        return $this->back($response, 'orders.cancelled');
    }

    // admin/staff
    public function updateStatus(Request $request, $id)
    {
        $response = $this->api()->patch('/orders/' . $id . '/status', $request->only('status', 'item_count'));

        return $this->back($response, 'orders.status_updated');
    }

    // go back to the orders page with a success or error message
    private function back($response, $successMessage)
    {
        if ($response->successful()) {
            return redirect('/orders')->with('success', __($successMessage));
        }

        return redirect('/orders')->with('error', $response->json('message') ?? __('orders.failed'));
    }
}
