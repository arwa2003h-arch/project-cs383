<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Login register logout page (Norah)
// not touch the users table -- send the form to auth-service
class AuthPageController extends Controller
{
    // GET /login
    public function showLogin()
    {
        if (session('token')) {
            return redirect('/'); // already logged in
        }

        return view('auth.login');
    }

    // POST /login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $response = $this->authApi()->post('/api/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);
        } catch (ConnectionException $e) {
            return back()->withInput($request->only('email'))
                ->with('error', __('account.service_down'));
        }

        if ($response->successful()) {
            $this->saveLogin($response);

            return redirect('/')->with('success', __('account.welcome_back', ['name' => session('name')]));
        }

        return $this->failed($response, $request->only('email'));
    }

    // GET /register
    public function showRegister()
    {
        if (session('token')) {
            return redirect('/');
        }

        return view('auth.register');
    }

    // POST /register
    public function register(Request $request)
    {
        //auth-service checks everything again
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        try {
            $response = $this->authApi()->post('/api/register', [
                'name' => $request->name,
                'email'=> $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ]);
        } catch (ConnectionException $e) {
            return back()->withInput($request->only('name', 'email', 'phone'))
                ->with('error', __('account.service_down'));
        }

        if ($response->successful()) {
            $this->saveLogin($response); // registered = log in

            return redirect('/')->with('success', __('account.registered', ['name' => session('name')]));
        }

        return $this->failed($response, $request->only('name', 'email', 'phone'));
    }

    // POST /logout
    public function logout(Request $request)
    {
        if (session('token')) {
            try {
                $this->authApi()->withToken(session('token'))->post('/api/logout');
            } catch (ConnectionException $e) {
                // not important =delete the token here 
            }
        }

        // delete only keys 
        $request->session()->forget(['token', 'name', 'email', 'role', 'user_id']);
        $request->session()->regenerate();

        return redirect('/')->with('success', __('account.logged_out'));
    }


    private function authApi()
    {
        return Http::baseUrl(config('services.auth.url'))->acceptJson()->timeout(10);
    }

    //keep login data in the session
    private function saveLogin(Response $response): void
    {
        session()->regenerate(); //new session id after login (safer)

        session([
            'token'   => $response->json('token'),
            'user_id' => $response->json('user.id'),
            'name'    => $response->json('user.name'),
            'email'   => $response->json('user.email'),
            'role'    => $response->json('user.role'),
        ]);
    }

    //error answer from auth-service to message for form
    private function failed(Response $response, array $oldInput)
    {
        if ($response->status() === 422) {
            //validation errors from auth-service
            return back()->withInput($oldInput)->withErrors($response->json('errors') ?? []);
        }

        if ($response->status() === 401) {
            return back()->withInput($oldInput)->withErrors(['email' => __('account.invalid_login')]);
        }
        
        if ($response->status() === 403) {
            return back()->withInput($oldInput)->withErrors(['email' => __('account.deactivated')]);
        }

        if ($response->status() === 429) {
            return back()->withInput($oldInput)->with('error', __('account.too_many'));
        }

        return back()->withInput($oldInput)->with('error', __('account.unexpected'));
    }
}