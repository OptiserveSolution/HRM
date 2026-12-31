<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Signs out staff who were already logged in when their company was deleted.
 */
class BlockRemovedCompany
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->companyRemoved()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => __('Your company account is no longer active. Please contact administrator.'),
            ]);
        }

        return $next($request);
    }
}
