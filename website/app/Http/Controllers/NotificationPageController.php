<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

// Website page "My notifications". The data comes from the Notification service API.
class NotificationPageController extends Controller
{
    private function api()
    {
        return Http::withToken(session('token'))
            ->acceptJson()
            ->baseUrl(config('services.notification.url') . '/api'); // Notification service (address in .env)
    }

    public function index()
    {
        try {
            // the service knows who the customer is from the token
            $response = $this->api()->get('/notifications');
            $notifications = $response->successful() ? $response->json('data') : [];

            if ($response->status() == 401) {
                session()->now('error', __('notifications.login_first'));
            }
        } catch (ConnectionException $e) {
            // Notification service is down: open the page with a message
            session()->now('error', __('notifications.service_down'));
            $notifications = [];
        }

        return view('notifications.index', ['notifications' => $notifications]);
    }

    public function markAsRead($id)
    {
        try {
            $this->api()->patch("/notifications/$id/read");
        } catch (ConnectionException $e) {
            return back()->with('error', __('notifications.service_down'));
        }

        return back();
    }
}
