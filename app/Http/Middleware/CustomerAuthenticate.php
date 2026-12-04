<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::guard('customer')->check()) {
            return redirect()->guest(route('customer.login'));
        }
        abort_unless(Auth::guard('customer')->user()->status, 403, 'Verifikasi alamat email terlebih dahulu.');

        return $next($request);
    }
}
