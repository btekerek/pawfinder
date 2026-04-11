<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isSuspended()) {
            // Allow suspended users to access the contact form so they can reach the admin
            if ($request->is('contact') || $request->is('contact/*')) {
                return $next($request);
            }

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $contactUrl = route('contact.form', [
                'email' => $request->user()->email,
            ]);

            return redirect('/login')->with('error', 'Your account has been suspended. Please <a href="' . $contactUrl . '" class="underline font-semibold">use the contact form</a> to reach out to the admin.');
        }

        return $next($request);
    }
}
