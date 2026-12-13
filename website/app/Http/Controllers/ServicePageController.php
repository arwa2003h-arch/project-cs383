<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Website pages for laundry services. The data comes from the Order service API.
class ServicePageController extends Controller
{
    private function api()
    {
        // the token is saved in the session by the login page (Norah)
        return Http::withToken(session('token'))
            ->acceptJson()
            ->baseUrl(config('services.order.url') . '/api'); // Order service (address in .env)
    }

    // Services list for everyone (customer sees active services only)
    public function index()
    {
        $services = $this->getServices('/services');

        return view('services.index', ['services' => $services]);
    }

    // Admin page: all services + add / edit / deactivate
    public function adminIndex()
    {
        $services = $this->getServices('/services?all=1');

        return view('admin.services', ['services' => $services]);
    }

    // Reads the services list. If the Order service is down, the page still opens with a message.
    private function getServices($url)
    {
        try {
            $response = $this->api()->get($url);
        } catch (ConnectionException $e) {
            session()->now('error', __('services.service_down'));
            return [];
        }

        if ($response->status() == 401) {
            session()->now('error', __('services.login_first'));
        }

        return $response->successful() ? $response->json('data') : [];
    }

    public function store(Request $request)
    {
        $this->checkForm($request);

        try {
            $response = $this->api()->post('/services', $request->only('name_en', 'name_ar', 'unit_price'));
        } catch (ConnectionException $e) {
            return back()->with('error', __('services.service_down'));
        }

        return $this->backWithResult($response, __('services.added'));
    }

    public function update(Request $request, $id)
    {
        $this->checkForm($request);

        try {
            $response = $this->api()->put("/services/$id", $request->only('name_en', 'name_ar', 'unit_price'));
        } catch (ConnectionException $e) {
            return back()->with('error', __('services.service_down'));
        }

        return $this->backWithResult($response, __('services.updated'));
    }

    public function deactivate($id)
    {
        try {
            $response = $this->api()->delete("/services/$id");
        } catch (ConnectionException $e) {
            return back()->with('error', __('services.service_down'));
        }

        return $this->backWithResult($response, __('services.status_changed'));
    }

    public function activate($id)
    {
        try {
            $response = $this->api()->patch("/services/$id/activate");
        } catch (ConnectionException $e) {
            return back()->with('error', __('services.service_down'));
        }

        return $this->backWithResult($response, __('services.status_changed'));
    }

    // Check the form here first, so the error messages come in the page language (EN/AR).
    // The Order service checks the data again (same rules).
    private function checkForm(Request $request)
    {
        $request->validate([
            'name_en'    => 'required|string|max:100',
            'name_ar'    => 'required|string|max:100',
            'unit_price' => 'required|numeric|min:1|max:1000',
        ]);
    }

    // 422 = validation errors from the API, show them under the form
    private function backWithResult($response, $successMessage)
    {
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        // 401 = not logged in, 403 = logged in but not admin
        if ($response->status() == 401) {
            return back()->with('error', __('services.login_first'));
        }

        if ($response->status() == 403) {
            return back()->with('error', __('services.not_allowed'));
        }

        if ($response->failed()) {
            return back()->with('error', __('services.error'));
        }

        return back()->with('success', $successMessage);
    }
}
