<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function request(Request $request)
    {
        return view('auth.password', ['customer' => $request->is('member/*'), 'token' => null]);
    }

    public function email(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $customer = $request->is('member/*');
        Password::broker($customer ? 'customers' : 'users')->sendResetLink($request->only('email'), function ($user, $token) use ($customer) {
            $url = route($customer ? 'customer.password.reset' : 'password.reset', ['token' => $token, 'email' => $user->email]);
            Mail::raw('Atur ulang password Anda melalui '.$url.' . Tautan berlaku selama 60 menit.', fn ($mail) => $mail->to($user->email)->subject('Reset password Toko Online'));
        });

        return back()->with('success', 'Jika email terdaftar, tautan reset telah dikirim.');
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.password', ['customer' => $request->is('member/*'), 'token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate(['email' => 'required|email', 'token' => 'required|string', 'password' => 'required|string|min:12|confirmed']);
        $customer = $request->is('member/*');
        $status = Password::broker($customer ? 'customers' : 'users')->reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });
        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
        }

        return redirect()->route($customer ? 'customer.login' : 'login')->with('success', 'Password diperbarui.');
    }
}
