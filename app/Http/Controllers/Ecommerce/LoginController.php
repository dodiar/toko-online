<?php

namespace App\Http\Controllers\Ecommerce;

use App\Http\Controllers\Controller;
use App\Mail\CustomerRegisterMail;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function loginForm()
    {
        return view('auth.login', ['customer' => true]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::guard('customer')->attempt([...$credentials, 'status' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email/password salah atau email belum diverifikasi.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('customer.dashboard'));
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:customers',
            'password' => 'required|string|min:12|confirmed',
        ]);
        $customer = Customer::create([...$data, 'activate_token' => hash('sha256', Str::random(64))]);
        Mail::to($customer->email)->send(new CustomerRegisterMail($customer));

        return redirect()->route('customer.login')->with('success', 'Akun dibuat. Buka tautan verifikasi di email (lokal menggunakan log email).');
    }

    public function verify(Request $request, Customer $customer)
    {
        $customer->update(['status' => true, 'activate_token' => null, 'email_verified_at' => now()]);

        return redirect()->route('customer.login')->with('success', 'Email terverifikasi. Silakan masuk.');
    }

    public function dashboard()
    {
        return view('ecommerce.dashboard', ['orders' => Auth::guard('customer')->user()->orders()->latest()->paginate(10)]);
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('front.index');
    }
}
